@extends('layouts.admin')
@section('content')
    <div class="container">
        <div class="row mt-2">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-body">
                        <h3>Quotation {{ $quotation->reference }}</h3>
                        <table class="table">
                            <tbody>
                                <tr><th style="width:220px">Name</th><td>{{ $quotation->name }}</td></tr>
                                <tr><th>Company</th><td>{{ $quotation->company ?: '—' }}</td></tr>
                                <tr><th>Email</th><td><a href="mailto:{{ $quotation->email }}">{{ $quotation->email }}</a></td></tr>
                                <tr><th>Phone / WhatsApp</th><td><a href="tel:{{ preg_replace('/\s+/', '', $quotation->phone) }}">{{ $quotation->phone }}</a></td></tr>
                                <tr><th>Service</th><td>{{ $quotation->service ?: '—' }}</td></tr>
                                <tr><th>Related project</th><td>{{ $quotation->project ?: '—' }}</td></tr>
                                <tr><th>Location</th><td>{{ $quotation->location ?: '—' }}</td></tr>
                                <tr><th>Approx. size</th><td>{{ $quotation->size ?: '—' }}</td></tr>
                                <tr><th>Received</th><td>{{ $quotation->created_at?->format('d M Y, h:i A') }}</td></tr>
                                <tr><th>Requirement</th><td>{!! nl2br(e($quotation->message)) !!}</td></tr>
                                <tr><th>Attachment</th>
                                    <td>
                                        @if($quotation->attachment)
                                            <a href="{{ route('admin.quotation.download', $quotation->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-download"></i> Download ({{ basename($quotation->attachment) }})</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                                <tr><th>Status</th><td>{{ $quotation->is_read ? 'Read' : 'New' }}{{ $quotation->is_important ? ' · Important' : '' }}</td></tr>
                            </tbody>
                        </table>
                        <a href="{{ route('admin.quotation.index') }}" class="btn btn-secondary">← Back to Quotations</a>
                        <a href="{{ route('admin.quotation.mark-important', $quotation->id) }}" class="btn btn-warning"><i class="fa fa-star"></i> Mark Important</a>
                        <form action="{{ route('admin.quotation.destroy', $quotation->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this quotation request?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
