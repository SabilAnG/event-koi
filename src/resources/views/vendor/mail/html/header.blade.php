@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
<table cellpadding="0" cellspacing="0" border="0" align="center" style="margin: 0 auto;">
<tr>
<td style="vertical-align: middle; padding-right: 12px;">
<div style="display: inline-block; width: 42px; height: 42px; background: linear-gradient(135deg, #fa5252 0%, #e03131 100%); border-radius: 12px; text-align: center; line-height: 42px; color: white; font-weight: 700; font-size: 22px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">K</div>
</td>
<td style="vertical-align: middle;">
<span style="font-size: 19px; font-weight: 700; color: #1e293b; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">{!! $slot !!}</span>
<br>
<span style="font-size: 10px; font-weight: 600; color: #94a3b8; letter-spacing: 2px; text-transform: uppercase; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Event Platform</span>
</td>
</tr>
</table>
</a>
</td>
</tr>
