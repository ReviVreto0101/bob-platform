@extends('business.layouts.master')
@section('content')
    <div class="staff-section desktop">
        <!-- Search Bar -->
        <h2>@lang("Staff")</h2>
        <div class="search-bar">
            <div class="search-box">
                <form id="SubmitForm">
                    <img src="/assets/images/search.png" alt="">
                    <input type="search" name="searchInput" class="navbar-search-field" id="searchInput" autocomplete="off"
                        placeholder="@lang('Kërko')">
                </form>

                <a href="{{ route('business.staff.add') }}" type="button" class="add-btn">+ @lang("Add New Staff")</a>


            </div>
        </div>

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-beachbar" role="tabpanel" aria-labelledby="pills-beachbar-tab">
                <table class="staff-table">
                    <thead>
                        <tr>
                            <th>@lang("Name")</th>
                            <th>@lang("Email")</th>
                            <th>@lang("Phone")</th>
                            {{--  <th>@lang("ID")</th>  --}}
                            <th>@lang("Role")</th>
                            <th>@lang("Action")</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staff->users as $user)
                            <tr>
                                <td>
                                    <img src="/assets/images/business/staff/staff_profile_icon.png" alt="staff-photo"
                                        class="staff-photo">
                                    <span>{{ $user->full_name }}</span>
                                </td>
                                <td> {{ $user->email }}</td>
                                <td> {{ $user->phone }}</td>

                                <td> @php echo $staff->staffBadge($user->pivot->role ); @endphp</td>

                                <td>
                                    <a href="{{ route('business.staff.edit', [$user->id]) }}" class="btn ">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <button href="javascript:void(0)" class="btn  confirmationBtn"
                                        data-action="{{ route('business.staff.remove', $user->id) }}">
                                        <span class="fa fa-trash"></span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="staff-section mobile">
        <!-- Search Bar -->
        <div class="search-bar">
            <h2>@lang("Staff")</h2>
            <div class="search-box">
            <form id="SubmitForm" class="search-form">
                <img src="/assets/images/search.png" alt="Search Icon" class="search-icon">
                <input type="search" name="searchInput" class="navbar-search-field hidden" id="searchInput" autocomplete="off" placeholder="@lang('Kërko')">
            </form>
                <a href="{{ route('business.staff.add') }}" type="button" class="add-btn">+ @lang("Add New Staff")</a>
            </div>
        </div>

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-beachbar" role="tabpanel" aria-labelledby="pills-beachbar-tab">
                @foreach ($staff->users as $user)
                    <div class=staff-version-mobile>
                        <div>
                            <img src="/assets/images/business/staff/staff_profile_icon.png" alt="staff-photo"
                                class="staff-photo">
                            <span>{{ $user->full_name }}</span>
                        </div>
                        <p> @php echo $staff->staffBadge($user->pivot->role ); @endphp</p>
                        <p> {{ $user->email }}</p>
                        <p> {{ $user->phone }}</p>
                        <p>
                            <a href="{{ route('business.staff.edit', [$user->id]) }}" class="btn ">
                                <i class="fa fa-edit"></i>
                            </a>

                            <button href="javascript:void(0)" class="btn  confirmationBtn"
                                data-action="{{ route('business.staff.remove', $user->id) }}">
                                <span class="fa fa-trash"></span>
                            </button>
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <x-confirmation-modal></x-confirmation-modal>
@endsection


@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const confirmationBtns = document.querySelectorAll('.confirmationBtn');
            confirmationBtns.forEach(button => {
                button.addEventListener('click', function() {
                    const action = button.getAttribute('data-action');
                    const deleteUserForm = document.getElementById('deleteUserForm');
                    deleteUserForm.setAttribute('action', action);
                    $('#deleteConfirmationModal').modal('show');
                });
            });
        });
    </script>
@endsection
