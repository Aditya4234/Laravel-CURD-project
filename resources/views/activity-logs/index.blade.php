@extends('layouts.promanage')

@section('title', 'Activity Logs')
@section('heading', 'Activity Logs')
@section('subtitle', 'Audit trail of everything that happened')

@section('content')
    <div class="pm-card">
        @if ($logs->isEmpty())
            <div class="pm-empty">
                <i class="fa-regular fa-clock"></i>
                No activity recorded yet.
            </div>
        @else
            <div class="table-responsive">
                <table class="table pm-table mb-0">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>Subject</th>
                            <th class="text-end">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="pm-avatar" style="width:32px;height:32px;font-size:0.7rem;">
                                            {{ strtoupper(substr($log->user?->name ?? '?', 0, 1)) }}
                                        </span>
                                        <span class="fw-medium">{{ $log->user?->name ?? 'System' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge text-bg-light border font-monospace">{{ $log->action }}</span>
                                </td>
                                <td class="text-secondary">{{ $log->description ?? '—' }}</td>
                                <td class="text-secondary small">
                                    @if ($log->subject)
                                        {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-end text-secondary small text-nowrap">
                                    {{ $log->created_at->format('d M Y, H:i') }}
                                    <div class="text-secondary-emphasis">{{ $log->created_at->diffForHumans() }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pm-card-body border-top">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
