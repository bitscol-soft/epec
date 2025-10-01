@extends('layouts.admin')
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/backend/plugins/toastr/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
@endpush
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12 mt-2">
                <div class="heading d-flex justify-content-between">
                    <h3>Pages</h3>
                    <a href="{{ route('admin.page.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Add New
                        page
                    </a>
                </div>
                <div class="card mt-2">
                    <div class="card-body">
                        <table class="table text-center">
                            <thead>
                                <tr>
                                    <th>SI</th>
                                    <th>Title</th>
                                    <th>Banner Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pages as $page)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td class="w-25">{{ $page->title }}</td>
                                        <td class="w-25"><img class="w-50" src="{{ asset($page?->image?->url) }}">
                                        </td>
                                        <td>
                                            <button type="button" onclick='handleCopy("{{route("page.show",$page?->slug)}}")' class="btn btn-warning" title="Edit" style="color: #fff;">
                                                <i class="fa fa-copy"></i>
                                            </button>
                                            @includeIf('components.buttons.edit', [
                                                'url' => route('admin.page.edit', $page->id),
                                            ])@includeIf('components.buttons.delete', [
                                                'url' => route('admin.page.delete', $page->id),
                                            ])
                                        </td>
                                    </tr>
                                @empty
                                    No Item Found
                                @endforelse

                            </tbody>

                        </table>
                        {{-- <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-end">
                                {{ $teams->links() }}
                            </ul>
                        </nav> --}}
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
@push('js')
    <script src="{{ asset('assets/backend/plugins/toastr/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/backend/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    @include('components.toast.success')
    @include('components.toast.error')
    @include('components.alert.delete')
    <script>
        function handleCopy(text){
            
            const textarea = document.createElement("textarea");
             
            textarea.value = text;
              
            document.body.appendChild(textarea);
            
            textarea.select();
            
            document.execCommand("copy");
            
            document.body.removeChild(textarea);
            $(document).Toasts('create', {
             class: 'bg-success',
             title: 'Link copied',
             autohide: true,
             delay: 1000,
             icon: 'fas fa-check fa-lg',
         })
            
        }
    </script>
@endpush
