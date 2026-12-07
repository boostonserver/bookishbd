@extends('adminlte::page')

@section('title', 'System Maintenance')

@section('content_header')
    <div class="d-flex justify-content-between align-items-start flex-wrap">
        <div>
            <h1 class="m-0 text-dark">
                <i class="fas fa-tools mr-2 text-primary"></i>
                System Maintenance
            </h1>
            <small class="text-muted">
                Secure Laravel deployment, cache, database and worker command center.
            </small>
        </div>

        <div class="mt-2 mt-md-0 d-flex align-items-center">
            <span class="badge badge-{{ $system['environment'] === 'production' ? 'danger' : 'warning' }} p-2 mr-2">
                {{ strtoupper($system['environment']) }}
            </span>
            <span class="badge badge-{{ $system['debug'] ? 'danger' : 'success' }} p-2">
                DEBUG {{ $system['debug'] ? 'ON' : 'OFF' }}
            </span>
        </div>
    </div>
@stop

@section('content')
    @if ($system['environment'] === 'production')
        <div class="alert alert-warning shadow-sm border-left border-warning" style="border-left-width: 4px !important;">
            <div class="d-flex">
                <i class="fas fa-exclamation-triangle fa-lg mt-1 mr-3"></i>
                <div>
                    <strong>Production environment.</strong>
                    Commands execute against the live application. High-risk actions require your current admin password and an explicit confirmation phrase.
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h4 class="mb-1">Laravel {{ $system['laravel'] }}</h4>
                    <p>PHP {{ $system['php'] }}</p>
                </div>
                <div class="icon"><i class="fab fa-laravel"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h4 class="mb-1">{{ strtoupper($system['database']) }}</h4>
                    <p>Database connection</p>
                </div>
                <div class="icon"><i class="fas fa-database"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h4 class="mb-1">{{ strtoupper($system['cache']) }}</h4>
                    <p>Application cache</p>
                </div>
                <div class="icon"><i class="fas fa-memory"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h4 class="mb-1">{{ strtoupper($system['queue']) }}</h4>
                    <p>Queue connection</p>
                </div>
                <div class="icon"><i class="fas fa-layer-group"></i></div>
            </div>
        </div>
    </div>

    @if (!$canExecute)
        <div class="alert alert-info">
            <i class="fas fa-lock mr-2"></i>
            You have read-only access to this console. Ask a Super Admin for <code>system.maintenance.execute</code> permission to execute commands.
        </div>
    @endif

    @foreach ($commandGroups as $group => $commands)
        <div class="card card-outline card-primary shadow-sm mb-4">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    {{ $group }}
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach ($commands as $key => $command)
                        @php
        $risk = $command['risk'] ?? 'safe';
        $riskTheme = match ($risk) {
            'high' => 'danger',
            'medium' => 'warning',
            default => 'success',
        };
                        @endphp

                        <div class="col-xl-4 col-lg-6 mb-3">
                            <div class="maintenance-command-card h-100 border rounded bg-white p-3 d-flex flex-column">
                                <div class="d-flex align-items-start justify-content-between mb-2">
                                    <div class="d-flex align-items-center">
                                        <div class="command-icon bg-{{ $command['theme'] ?? 'secondary' }} text-white mr-3">
                                            <i class="{{ $command['icon'] ?? 'fas fa-terminal' }}"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0 font-weight-bold">{{ $command['label'] }}</h5>
                                            <span class="badge badge-{{ $riskTheme }} mt-1">
                                                {{ strtoupper($risk) }} RISK
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-muted small flex-grow-1 mb-3">
                                    {{ $command['description'] }}
                                </p>

                                <div class="terminal-command mb-3">
                                    <code>{{ $command['display'] }}</code>
                                </div>

                                <button
                                    type="button"
                                    class="btn btn-{{ $command['theme'] ?? 'secondary' }} btn-block run-command"
                                    data-key="{{ $key }}"
                                    data-label="{{ $command['label'] }}"
                                    data-command="{{ $command['display'] }}"
                                    data-risk="{{ $risk }}"
                                    data-confirmation="{{ $command['confirmation'] ?? '' }}"
                                    data-password="{{ !empty($command['requires_password']) ? '1' : '0' }}"
                                    @disabled(!$canExecute)
                                >
                                    <i class="fas fa-play mr-1"></i>
                                    Run Command
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach

    <div class="card card-outline card-dark shadow-sm">
        <div class="card-header d-flex align-items-center">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-history mr-1"></i>
                Execution History
            </h3>
            <span class="badge badge-light ml-auto">Last {{ $runs->count() }} runs</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Command</th>
                        <th>Admin</th>
                        <th>Status</th>
                        <th>Exit</th>
                        <th>Duration</th>
                        <th>Executed</th>
                        <th class="text-right">Output</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($runs as $run)
                        @php
    $statusTheme = match ($run->status) {
        'succeeded' => 'success',
        'failed' => 'danger',
        'running' => 'primary',
        'blocked' => 'warning',
        default => 'secondary',
    };
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $run->command_label }}</strong>
                                <div><code class="small">{{ $run->display_command }}</code></div>
                            </td>
                            <td>
                                {{ $run->admin?->name ?? 'Deleted admin' }}
                                <div class="text-muted small">{{ $run->admin?->email }}</div>
                            </td>
                            <td><span class="badge badge-{{ $statusTheme }}">{{ strtoupper($run->status) }}</span></td>
                            <td>{{ $run->exit_code ?? '—' }}</td>
                            <td>{{ $run->duration_ms !== null ? number_format($run->duration_ms / 1000, 2) . 's' : '—' }}</td>
                            <td>
                                {{ $run->created_at?->format('d M Y, h:i:s A') }}
                                <div class="small text-muted">{{ $run->created_at?->diffForHumans() }}</div>
                            </td>
                            <td class="text-right">
                                <button
                                    class="btn btn-sm btn-outline-dark view-output"
                                    data-url="{{ route('admin.maintenance.runs.show', $run) }}"
                                >
                                    <i class="fas fa-terminal mr-1"></i> View
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-terminal fa-2x mb-2 d-block"></i>
                                No maintenance commands have been executed yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="commandConfirmModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="fas fa-terminal mr-2"></i>Confirm Maintenance Command</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <form id="commandRunForm">
                    @csrf
                    <div class="modal-body">
                        <div id="commandRiskAlert" class="alert alert-warning"></div>

                        <div class="form-group">
                            <label>Command</label>
                            <div class="terminal-command"><code id="commandPreview"></code></div>
                        </div>

                        <div id="confirmationGroup" class="form-group d-none">
                            <label>Confirmation phrase</label>
                            <p class="small text-muted mb-2">
                                Type <strong id="confirmationPhrase"></strong> exactly to continue.
                            </p>
                            <input id="confirmationInput" type="text" class="form-control" autocomplete="off">
                        </div>

                        <div id="passwordGroup" class="form-group d-none">
                            <label>Current admin password</label>
                            <input id="passwordInput" type="password" class="form-control" autocomplete="current-password">
                            <small class="form-text text-muted">Your password is validated server-side and is never written to the execution log.</small>
                        </div>

                        <div id="commandError" class="alert alert-danger d-none mb-0"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                        <button id="executeButton" type="submit" class="btn btn-primary">
                            <i class="fas fa-play mr-1"></i> Execute
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="commandOutputModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <div>
                        <h5 id="outputTitle" class="modal-title mb-1">Command Output</h5>
                        <code id="outputCommand" class="text-warning"></code>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body bg-dark p-0">
                    <pre id="outputContent" class="maintenance-output mb-0"></pre>
                </div>
                <div class="modal-footer">
                    <span id="outputMeta" class="small text-muted mr-auto"></span>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .maintenance-command-card {
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .maintenance-command-card:hover {
            transform: translateY(-2px);
            border-color: #adb5bd !important;
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .08);
        }
        .command-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex: 0 0 44px;
        }
        .terminal-command {
            background: #111827;
            border: 1px solid #253047;
            color: #d1fae5;
            padding: .65rem .8rem;
            border-radius: .45rem;
            overflow-x: auto;
        }
        .terminal-command code {
            color: #86efac;
            white-space: nowrap;
        }
        .maintenance-output {
            min-height: 360px;
            max-height: 70vh;
            padding: 1.25rem;
            color: #d1fae5;
            background: #090d14;
            font-size: 13px;
            line-height: 1.55;
            white-space: pre-wrap;
            word-break: break-word;
            overflow: auto;
        }
    </style>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const runUrl = @json(route('admin.maintenance.run'));
            const csrf = @json(csrf_token());
            let selected = null;
            let refreshAfterOutput = false;

            const confirmModal = $('#commandConfirmModal');
            const outputModal = $('#commandOutputModal');
            const form = document.getElementById('commandRunForm');
            const executeButton = document.getElementById('executeButton');
            const errorBox = document.getElementById('commandError');

            function setError(message) {
                errorBox.textContent = message || 'The command could not be executed.';
                errorBox.classList.remove('d-none');
            }

            function clearError() {
                errorBox.textContent = '';
                errorBox.classList.add('d-none');
            }

            async function readJsonResponse(response) {
                const contentType = response.headers.get('content-type') || '';
                const body = await response.text();

                if (contentType.includes('application/json') || contentType.includes('+json')) {
                    try {
                        return {
                            isJson: true,
                            data: body ? JSON.parse(body) : {},
                        };
                    } catch (error) {
                        return {
                            isJson: false,
                            data: {
                                message: `The server returned invalid JSON (HTTP ${response.status}). Check storage/logs/laravel.log.`,
                            },
                        };
                    }
                }

                const statusMessages = {
                    401: 'Your admin session is no longer authenticated. Sign in again and retry.',
                    403: 'You are not authorized to perform this maintenance action.',
                    419: 'Your session or CSRF token expired. Refresh the page and retry.',
                    429: 'Too many maintenance requests were submitted. Try again shortly.',
                    500: 'Laravel returned a server error. Check storage/logs/laravel.log for the underlying exception.',
                    503: 'The application is temporarily unavailable or in maintenance mode.',
                };

                const redirectedToLogin = response.redirected && /\/login(?:\?|$)/i.test(response.url);

                return {
                    isJson: false,
                    data: {
                        message: redirectedToLogin
                            ? 'Your admin session expired and the request was redirected to the login page. Refresh and sign in again.'
                            : (statusMessages[response.status]
                                || `The server returned HTML/text instead of JSON (HTTP ${response.status}). Check authentication, middleware, and storage/logs/laravel.log.`),
                    },
                };
            }

            function renderOutput(run) {
                document.getElementById('outputTitle').textContent = run.label || 'Command Output';
                document.getElementById('outputCommand').textContent = run.command || '';
                document.getElementById('outputContent').textContent = run.output || '(No output)';
                document.getElementById('outputMeta').textContent = [
                    run.status ? 'Status: ' + run.status.toUpperCase() : null,
                    run.exit_code !== null && run.exit_code !== undefined ? 'Exit: ' + run.exit_code : null,
                    run.duration ? 'Duration: ' + run.duration : null
                ].filter(Boolean).join(' • ');
                outputModal.modal('show');
            }

            document.querySelectorAll('.run-command').forEach(function (button) {
                button.addEventListener('click', function () {
                    selected = {
                        key: this.dataset.key,
                        label: this.dataset.label,
                        command: this.dataset.command,
                        risk: this.dataset.risk,
                        confirmation: this.dataset.confirmation,
                        password: this.dataset.password === '1'
                    };

                    clearError();
                    document.getElementById('commandPreview').textContent = selected.command;
                    document.getElementById('confirmationPhrase').textContent = selected.confirmation;
                    document.getElementById('confirmationInput').value = '';
                    document.getElementById('passwordInput').value = '';

                    document.getElementById('confirmationGroup').classList.toggle('d-none', !selected.confirmation);
                    document.getElementById('passwordGroup').classList.toggle('d-none', !selected.password);

                    const alert = document.getElementById('commandRiskAlert');
                    alert.className = 'alert ' + (selected.risk === 'high' ? 'alert-danger' : 'alert-warning');
                    alert.innerHTML = selected.risk === 'high'
                        ? '<strong>High-risk operation.</strong> Review the command carefully before executing it on the current environment.'
                        : 'This command changes application runtime state. Review it before execution.';

                    confirmModal.modal('show');
                });
            });

            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                if (!selected) return;

                clearError();
                executeButton.disabled = true;
                executeButton.innerHTML = '<span class="spinner-border spinner-border-sm mr-2"></span>Running...';

                try {
                    const response = await fetch(runUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({
                            command: selected.key,
                            confirmation: document.getElementById('confirmationInput').value || null,
                            password: document.getElementById('passwordInput').value || null
                        })
                    });

                    const result = await readJsonResponse(response);
                    const data = result.data || {};

                    if (!result.isJson) {
                        setError(data.message || 'The command response could not be read.');
                        return;
                    }

                    if (!response.ok) {
                        if (data.run) {
                            refreshAfterOutput = true;
                            confirmModal.modal('hide');
                            renderOutput(data.run);
                            return;
                        }

                        const errors = data.errors || {};
                        const firstError = Object.values(errors).flat()[0];
                        setError(firstError || data.message || 'The command could not be executed.');
                        return;
                    }

                    if (!data.run) {
                        setError(data.message || 'The command completed without a readable execution record.');
                        return;
                    }

                    refreshAfterOutput = true;
                    confirmModal.modal('hide');
                    renderOutput(data.run);
                } catch (error) {
                    console.log(error);
                    setError('The request failed before a command result was received. Check the server logs and network connection.');
                } finally {
                    executeButton.disabled = false;
                    executeButton.innerHTML = '<i class="fas fa-play mr-1"></i> Execute';
                    document.getElementById('passwordInput').value = '';
                }
            });

            outputModal.on('hidden.bs.modal', function () {
                if (refreshAfterOutput) {
                    window.location.reload();
                }
            });

            document.querySelectorAll('.view-output').forEach(function (button) {
                button.addEventListener('click', async function () {
                    this.disabled = true;

                    try {
                        const response = await fetch(this.dataset.url, {
                            headers: {'Accept': 'application/json'}
                        });

                        const result = await readJsonResponse(response);

                        if (!result.isJson) {
                            throw new Error(result.data?.message || 'Unable to load command output.');
                        }

                        if (!response.ok) {
                            throw new Error(result.data?.message || 'Unable to load command output.');
                        }

                        const run = result.data;
                        run.duration = run.duration_ms !== null && run.duration_ms !== undefined
                            ? (run.duration_ms / 1000).toFixed(2) + 's'
                            : null;
                        renderOutput(run);
                    } catch (error) {
                        window.alert(error.message);
                    } finally {
                        this.disabled = false;
                    }
                });
            });
        });
    </script>
@stop
