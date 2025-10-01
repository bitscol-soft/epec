@extends('layouts.admin')
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/backend/plugins/toastr/toastr.min.css') }}">
@endpush
@section('content')
    <div class="container">
        <div class="row mt-2">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-body">

                        
                        <div class="d-flex justify-content-between">
                            <span class="h4">Add New Service</span>
                            <a href="{{route('admin.service.index')}}" class="btn btn-warning">
                                <i class="fas fa-angle-left">
                                </i> Back         
                            </a>
                        </div>
                        <form enctype="multipart/form-data" method="POST" action="{{ route('admin.service.store') }}">
                            @csrf
                            @method('POST')
                            <div class="form-group">
                                <label for="name" class="form-label">Service Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter Image Title"
                                    id="edit-name" required>
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="d-flex my-2">

                                <img src="" alt="" id="img-preview" class="img-preview"
                                    style="width: 80px;">
                            </div>
                            <div class="form-group">
                                <span class="form-label">Service Icon</span>
                                <label for="image" class="form-label image-label p-2">
                                    <span class="form-label">Choose Image</span>
                                    <input type="file" name="image" class="form-control d-none" id="image">
                                </label>
                                @error('image')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="name" class="form-label">Service Detail</label>
                                <textarea id="detail" class="form-control" name='detail'>{{old('detail')}}</textarea>
                                @error('detail')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success submit-btn">Save</button>

                            </div>

                        </form>
                    </div>


                </div>
            </div>
            
        </div>
    </div>
    
@endsection
@push('js')
    <script src="{{ asset('assets/backend/plugins/toastr/toastr.min.js') }}"></script>

    @include('components.scripts.image-preview', ['id' => 'image', 'preview' => 'img-preview'])
    @include('components.scripts.image-preview', [
        'id' => 'gallery-image',
        'preview' => 'img-preview-new',
    ])
    @include('components.toast.error')
    @include('components.tinymce.tinymce', [
        'selector' => 'detail',
    ])
    
    
@endpush
