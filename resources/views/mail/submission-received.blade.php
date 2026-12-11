@php
    $s = $submission;
    $labels = ['product_type' => 'Ürün tipi', 'quantity' => 'Tahmini adet', 'has_formula' => 'Formül', 'tax_no' => 'Vergi no', 'store_type' => 'Mağaza tipi'];
    $rows = array_filter([
        'Ad soyad' => $s->name, 'Firma' => $s->company, 'E-posta' => $s->email, 'Telefon' => $s->phone,
        'Ülke' => $s->country, 'Şehir' => $s->city,
    ]);
    foreach ((array) $s->data as $k => $v) { if (filled($v)) { $rows[$labels[$k] ?? $k] = is_array($v) ? implode(', ', $v) : $v; } }
    $rows['Dil'] = strtoupper($s->locale);
@endphp
<!doctype html>
<html lang="tr"><body style="margin:0;background:#F1F5DD;font-family:Arial,Helvetica,sans-serif;color:#18210F">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px">
<tr><td style="padding:28px 32px 8px"><h1 style="margin:0;font-size:20px">Web sitesinden yeni başvuru</h1><p style="margin:6px 0 0;color:#57604A;font-size:14px">{{ $s->created_at->format('d.m.Y H:i') }} · #{{ $s->id }}</p></td></tr>
<tr><td style="padding:16px 32px">
<table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="font-size:14px;border-collapse:collapse">
@foreach ($rows as $k => $v)
<tr><td style="width:160px;color:#57604A;border-bottom:1px solid #E6EBCF;vertical-align:top">{{ $k }}</td><td style="border-bottom:1px solid #E6EBCF">{{ $v }}</td></tr>
@endforeach
</table>
@if ($s->message)<p style="margin:20px 0 0;font-size:14px;line-height:22px;white-space:pre-line">{{ $s->message }}</p>@endif
</td></tr>
<tr><td style="padding:8px 32px 28px"><a href="{{ url('/admin/submissions') }}" style="display:inline-block;background:#2C5800;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:999px;font-size:14px">Panelde aç</a>
<p style="margin:14px 0 0;color:#57604A;font-size:12px">Bu e-postayı yanıtlarsanız yanıt doğrudan başvuru sahibine gider.</p></td></tr>
</table></td></tr></table>
</body></html>
