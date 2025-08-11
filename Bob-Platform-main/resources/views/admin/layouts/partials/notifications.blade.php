<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" data-bs-auto-close="outside"
        data-bs-toggle="dropdown" href="javascript:;"><i class="material-icons-outlined">notifications</i>
        <span class="badge-notify">{{ $adminNotificationCount }}</span>
    </a>
    <div class="dropdown-menu dropdown-notify dropdown-menu-end shadow">
        <div class="px-3 py-1 d-flex align-items-center justify-content-between border-bottom">
            <h5 class="notiy-title mb-0">@lang("Notifications")</h5>
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle dropdown-toggle-nocaret option" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="material-icons-outlined">more_vert</span>
                </button>
                <div class="dropdown-menu dropdown-option dropdown-menu-end shadow">
                    <div>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                            href="{{ route('admin.notifications.read.all') }}">
                            <i class="material-icons-outlined fs-6">done_all</i>@lang("Mark all as read")
                        </a>
                    </div>
                    <div>
                        <hr class="dropdown-divider">
                    </div>
                </div>
            </div>
        </div>


        <div class="notify-list">

            @forelse($adminNotifications as $notification)
                <div class="{{ $notification->read_status ? 'notification-read' : 'notification-unread' }}">

                    <a class="dropdown-item border-bottom py-2"
                        href="{{ route('admin.notifications.read', $notification->id) }}">

                        <div class="d-flex align-items-center gap-3">
                            <div class="">
                                <img src="{{ asset('assets/admin/images/notify-icon.jpg') }}" class="rounded-circle"
                                    width="35" height="35" alt="">
                            </div>
                            <div class="">
                                <h5 class="notify-title">{{ $notification->title }}</h5>
                                <p class="mb-0 notify-time">{{ $notification->created_at->diffForHumans() }}</p>

                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="card">
                    <div class="card-body text-center">
                        <small class="text-muted">@lang("No new notifications at the moment.")</small>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</li>
