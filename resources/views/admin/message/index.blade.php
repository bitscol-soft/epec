@extends('layouts.admin')
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/backend/plugins/toastr/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
@endpush
@section('content')
    <div class="container">
        <div class="row mt-2">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-body">

                        <h3>Visitor Messages</h3>
                        <table class="table text-center">
                            <thead>
                                <tr>
                                    <th>SI</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($messages as $message)
                                    <tr>
                                        <td>{{ $messages->firstItem() + $loop->index }}</td>
                                        <td class="text-capitalize position-relative">
                                            <a href="{{route('admin.message.show', $message->id)}}">
                                                
                                                {{ $message->name }}
                                                @if($message->is_important)
                                                    <span class="right badge badge-primary"><i class="fa fa-star"></i></span>
                                                    
                                                @endif  
                                                @if($message->is_read)
                                                    <span class="right badge badge-success"><i class="fa fa-check"></i></span>
                                                    
                                                @endif  
                                            </a>
                                            
                                        </td>
                                        <td class="text-capitalize">{{ $message->phone }}</td>
                                        <td>{{ $message->email }}</td>
                                        <td class="text-capitalize">
                                            
                                            @if(!$message->is_important)
                                            <a href="{{ route('admin.message.mark-important', $message->id) }}" id="edit-btn"
                                                class="btn btn-primary" title="Mark As Important" style="color: #fff;">
                                                <i class="fa fa-star"></i>
                                            </a> 
                                            @endif  
                                            
                                            @if(!$message->is_read)
                                            <a href="{{ route('admin.message.read-complete', $message->id) }}" id="edit-btn"
                                                class="btn btn-success" title="Mark As Read" style="color: #fff;">
                                                <i class="fa fa-check"></i>
                                            </a>  
                                            @endif  
                                            
                                            @includeIf('components.buttons.delete', [
                                                'url' => route('admin.message.destroy', $message->id),
                                            ])
                                        </td>

                                    </tr>
                                @empty
                                    No Message Found
                                @endforelse

                            </tbody>
                        </table>
                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-center">
                                {{ $messages->links() }}
                            </ul>
                        </nav>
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
@endpush
