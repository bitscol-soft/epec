<p>A new quotation request has been submitted on the EPEC website.</p>
<table>
    <tr><td><strong>Reference</strong></td><td>{{ $quotation->reference }}</td></tr>
    <tr><td><strong>Name</strong></td><td>{{ $quotation->name }}{{ $quotation->company ? ' (' . $quotation->company . ')' : '' }}</td></tr>
    <tr><td><strong>Email</strong></td><td>{{ $quotation->email }}</td></tr>
    <tr><td><strong>Phone / WhatsApp</strong></td><td>{{ $quotation->phone }}</td></tr>
    <tr><td><strong>Service</strong></td><td>{{ $quotation->service }}</td></tr>
    <tr><td><strong>Related project</strong></td><td>{{ $quotation->project }}</td></tr>
    <tr><td><strong>Location</strong></td><td>{{ $quotation->location }}</td></tr>
    <tr><td><strong>Approx. size</strong></td><td>{{ $quotation->size }}</td></tr>
    <tr><td><strong>Requirement</strong></td><td>{{ $quotation->message }}</td></tr>
    @if($quotation->attachment)
        <tr><td><strong>Attachment</strong></td><td>Stored in admin quotation #{{ $quotation->id }} ({{ $quotation->attachment }})</td></tr>
    @endif
</table>
<p>Manage it in the admin panel: Quotations inbox → #{{ $quotation->id }}.</p>
