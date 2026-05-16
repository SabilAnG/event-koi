<tr>
<td>
<table class="footer" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="content-cell" align="center">
<p style="color: #b0adc5; font-size: 12px; line-height: 1.6; margin: 0;">
{{ Illuminate\Mail\Markdown::parse($slot) }}
</p>
<p style="color: #b0adc5; font-size: 11px; margin-top: 16px;">
Email ini dikirim otomatis oleh sistem {{ config('app.name') }}. <br>
Mohon tidak membalas email ini.
</p>
<p style="color: #cbd5e1; font-size: 10px; margin-top: 12px;">
&copy; {{ date('Y') }} {{ config('app.name') }} · Platform Event Koi Show Indonesia
</p>
</td>
</tr>
</table>
</td>
</tr>
