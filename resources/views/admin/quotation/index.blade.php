@extends('layouts.admin')
@section('content')
    <div class="container">
        <div class="row mt-2">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-body">
                        <h3>Quotation Requests</h3>
                        <table class="table text-center">
                            <thead>
                                <tr>
                                    <th>SI</th>
                                    <th>Reference</th>
                                    <th>Name</th>
                                    <th>Company</th>
                                    <th>Service</th>
                                    <th>Phone</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($quotations as $quotation)
                                    <tr>
                                        <td>{{ $quotations->firstItem() + $loop->index }}</td>
                                        <td><a href="{{ route('admin.quotation.show', $quotation->id) }}">{{ $quotation->reference }}</a></td>
                                        <td class="text-capitalize">
                                            <a href="{{ route('admin.quotation.show', $quotation->id) }}">
                                                {{ $quotation->name }}
                                                @if($quotation->is_important)<span class="right badge badge-primary"><i class="fa fa-star"></i></span>@endif
                                                @unless($quotation->is_read)<span class="right badge badge-danger">New</span>@endunless
                                            </a>
                                        </td>
                                        <td>{{ $quotation->company }}</td>
                                        <td>{{ $quotation->service }}</td>
                                        <td>{{ $quotation->phone }}</td>
                                        <td>{{ $quotation->created_at?->format('d M Y, h:i A') }}</td>
                                        <td>
                                            <a href="{{ route('admin.quotation.show', $quotation->id) }}" class="btn btn-sm btn-info" title="View"><i class="fa fa-eye"></i></a>
                                            <a href="{{ route('admin.quotation.mark-important', $quotation->id) }}" class="btn btn-sm {{ $quotation->is_important ? 'btn-warning' : 'btn-primary' }}" title="Mark As Important"><i class="fa fa-star"></i></a>
                                            <form action="{{ route('admin.quotation.destroy', $quotation->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this quotation request?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8">No quotation requests yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $quotations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
