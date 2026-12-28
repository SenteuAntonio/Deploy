<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeploymentTarget;
use Illuminate\Support\Facades\Log;
use App\Services\Deployment\Ssh\SshHostKeyDiscoverer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DeploymentTargetController extends Controller
{
    public function index(): View
    {
        $targets = DeploymentTarget::query()
            ->latest()
            ->paginate(15);

        return view('admin.deployment-targets.index', compact('targets'));
    }

    public function create(): View
    {
        return view('admin.deployment-targets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'host' => [
                'required',
                'string',
                'max:255',
                Rule::unique('deployment_targets', 'host')
                    ->where(fn ($query) => $query->where('port', $request->integer('port', 22))),
            ],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'username' => ['required', 'string', 'max:100'],
            'private_key' => ['required', 'string', 'max:50000'],
            'passphrase' => ['nullable', 'string', 'max:2000'],
        ]);

        $target = DeploymentTarget::create([
            'name' => $validated['name'],
            'host' => $validated['host'],
            'port' => $validated['port'],
            'username' => $validated['username'],
            'private_key' => $validated['private_key'],
            'passphrase' => $validated['passphrase'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.deployment-targets.index')
            ->with('success', 'Deployment target registered. SSH verification has not been run.');
    }

    public function discoverFingerprint(
        DeploymentTarget $deploymentTarget,
        SshHostKeyDiscoverer $discovery
    ): RedirectResponse {
        if ($deploymentTarget->status === DeploymentTarget::STATUS_DISABLED) {
            return redirect()
                ->route('admin.deployment-targets.index')
                ->with('error', 'This deployment target is disabled.');
        }

        try {
            $fingerprint = $discovery->discover(
                $deploymentTarget->host,
                (int) $deploymentTarget->port,
                (int) config('deployment.ssh.connect_timeout', 10)
            );

            $deploymentTarget->forceFill([
                'discovered_host_fingerprint' => $fingerprint,
                'host_fingerprint' => null,
                'host_fingerprint_confirmed_at' => null,
                'status' => DeploymentTarget::STATUS_PENDING,
                'last_checked_at' => now(),
                'last_check_error' => null,
            ])->save();

            return redirect()
                ->route('admin.deployment-targets.index')
                ->with(
                    'success',
                    'Fingerprint discovered. Verify it against the target server before approving it.'
                );
        } catch (\Throwable $exception) {
            Log::warning('Deployment target SSH fingerprint discovery failed.', [
                'target_id' => $deploymentTarget->id,
                'exception' => get_class($exception),
            ]);

            $deploymentTarget->forceFill([
                'last_checked_at' => now(),
                'last_check_error' => 'SSH fingerprint discovery failed. Check the host, port, and SSH availability.',
            ])->save();

            return redirect()
                ->route('admin.deployment-targets.index')
                ->with('error', 'Fingerprint discovery failed. Check the target details and try again.');
        }
    }


    public function approveFingerprint(
        Request $request,
        DeploymentTarget $deploymentTarget
    ): RedirectResponse {
        $request->validate([
            'confirm_fingerprint' => ['required', 'accepted'],
        ]);

        if ($deploymentTarget->status === DeploymentTarget::STATUS_DISABLED) {
            return redirect()
                ->route('admin.deployment-targets.index')
                ->with('error', 'This deployment target is disabled.');
        }

        $fingerprint = trim(
            (string) $deploymentTarget->discovered_host_fingerprint
        );

        if (! preg_match('/^SHA256:[A-Za-z0-9+\\/]{43}$/D', $fingerprint)) {
            return redirect()
                ->route('admin.deployment-targets.index')
                ->with('error', 'Discover a valid SSH fingerprint before approving.');
        }

        $deploymentTarget->forceFill([
            'host_fingerprint' => $fingerprint,
            'host_fingerprint_confirmed_at' => now(),
            'status' => DeploymentTarget::STATUS_VERIFIED,
            'last_check_error' => null,
        ])->save();

        return redirect()
            ->route('admin.deployment-targets.index')
            ->with('success', 'SSH host fingerprint approved successfully.');
    }

}
