<p>Dear {{ $quotation->name }},</p>

<p>Thank you — we have received your quotation request and our engineering team will respond with pricing within 1 working day.</p>

<table cellpadding="6" cellspacing="0" border="1" style="border-collapse:collapse;border-color:#d9e2ee;width:100%;max-width:560px">
    <tr><td style="background:#0E2E50;color:#fff;width:36%">Reference</td><td><b>{{ $quotation->reference }}</b></td></tr>
    @if($quotation->service)<tr><td>Service</td><td>{{ $quotation->service }}</td></tr>@endif
    @if($quotation->project)<tr><td>Related project</td><td>{{ $quotation->project }}</td></tr>@endif
    @if($quotation->location)<tr><td>Location</td><td>{{ $quotation->location }}</td></tr>@endif
    @if($quotation->size)<tr><td>Approx. size</td><td>{{ $quotation->size }}</td></tr>@endif
</table>

<p>If you need to add drawings or details, just reply to this email with your reference number.</p>

<p>— EPEC<br>Environmental Protection Engineering &amp; Consultants Ltd<br>Uttara, Dhaka</p>
