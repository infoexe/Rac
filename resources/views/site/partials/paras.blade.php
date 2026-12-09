@foreach (preg_split('/\R{2,}/', trim((string) $text)) as $p) @if (trim($p) !== '')<p>{!! nl2br(e(trim($p))) !!}</p>@endif @endforeach
