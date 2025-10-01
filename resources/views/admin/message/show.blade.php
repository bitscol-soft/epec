@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row mt-2">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-body">

                        <h3>Visitor Message Details</h3>
                        <div class="row mb-2">
                            <div class="col-4">
                                Name :
                            </div>
                            <div class="col-6">
                                {{ $message->name }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4">
                                Email :
                            </div>
                            <div class="col-6">
                                {{ $message->email }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4">
                                Phone :
                            </div>
                            <div class="col-6">
                                {{ $message->phone }}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-2">
                                Message
                            </div>
                            <div class="col-12">
                                {{ $message->message }}
                            </div>
                        </div>
                    </div>


                </div>
            </div>

        </div>
    </div>
@endsection