@extends('admin.layouts.master')

@section('content')
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-person-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">@lang("All Businesses")</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('admin.businesses.create') }}" class="btn btn-outline-primary px-4 d-flex gap-2 btn-sm"
                    data-bs-toggle="modal" data-bs-target="#createFaqModal">
                    <i class="material-icons-outlined">add</i>@lang("Add New Question")
                </a>
            </div>
        </div>
    </div>

    <div class="card col-md-9">
        <div class="card-body">
            <div class="accordion" id="faqAccordion">
                @forelse($faqs as $key => $faq)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading{{ $key }}">
                            <button class="accordion-button @if ($key !== 0) collapsed @endif"
                                type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $key }}"
                                aria-expanded="{{ $key === 0 ? 'true' : 'false' }}"
                                aria-controls="collapse{{ $key }}">
                                {{ $faq->question }}
                            </button>
                        </h2>
                        <div id="collapse{{ $key }}"
                            class="accordion-collapse mt-1 collapse @if ($key === 0) show @endif"
                            aria-labelledby="heading{{ $key }}" data-bs-parent="#faqAccordion">
                            <div class="mt-1 d-flex gap-2  float-end">
                                <button id="editFaqButton" class="btn btn-sm btn-outline-success"
                                    onclick="handleEditFaq(this)" data-id="{{ $faq->id }}"
                                    data-question="{{ $faq->question }}" data-answer="{{ $faq->answer }}"
                                    data-bs-toggle="modal" data-bs-target="#editFaqModal"><i
                                        class="las la-edit"></i></button>

                                <button href="javascript:void(0)" class="btn btn-sm btn-outline-danger confirmationBtn"
                                    data-action="{{ route('admin.faqs.destroy', $faq->id) }}">
                                    <i class="las la-trash"></i>
                                </button>

                            </div>
                            <div class="accordion-body">

                                <hr>
                                {{ $faq->answer }}

                            </div>
                        </div>
                    </div>
                @empty
                    <span>@lang("No data available")</span>
                @endforelse
            </div>
        </div>
    </div>


    <div class="modal fade" id="editFaqModal" tabindex="-1" aria-labelledby="editFaqModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editFaqModalLabel">@lang("Edit FAQ")</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editFaqForm" action="{{ route('admin.faqs.update', 0) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="editQuestion" class="form-label">@lang("Question")</label>
                            <input type="text" class="form-control" id="editQuestion" name="question"
                                placeholder="Question" required>
                        </div>
                        <div class="mb-3">
                            <label for="editAnswer" class="form-label">@lang("Answer")</label>
                            <textarea class="form-control" id="editAnswer" name="answer" placeholder="Answer" required rows="8"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary float-end">@lang("Save")</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createFaqModal" tabindex="-1" aria-labelledby="createFaqModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editFaqModalLabel">@lang("New FAQ")</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editFaqForm" action="{{ route('admin.faqs.create') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="editQuestion" class="form-label">@lang("Question")</label>
                            <input type="text" class="form-control" id="editQuestion" name="question"
                                placeholder="Question" required>
                        </div>
                        <div class="mb-3">
                            <label for="editAnswer" class="form-label">@lang("Answer")</label>
                            <textarea class="form-control" id="editAnswer" name="answer" placeholder="Answer" required rows="8"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary float-end">@lang("Save")</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <x-confirmation-modal></x-confirmation-modal>
@endsection


<script>
    function handleEditFaq(button) {

        const id = button.getAttribute('data-id');
        const question = button.getAttribute('data-question');
        const answer = button.getAttribute('data-answer');

        const form = document.getElementById('editFaqForm');
        const baseAction = form.getAttribute('action').split('/').slice(0, -1).join('/');
        form.setAttribute('action', `${baseAction}/${id}`);
        document.getElementById('editQuestion').value = question;
        document.getElementById('editAnswer').value = answer;
    }
</script>
