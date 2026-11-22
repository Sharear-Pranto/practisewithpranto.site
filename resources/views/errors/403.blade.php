@php
    $text = isset($exception) ? trim((string) $exception->getMessage()) : '';

    if ($text === '' || $text === 'This action is unauthorized.') {
        $text = 'You do not have permission to see this page.';
    }
@endphp
@include('errors._shell', ['code' => 403, 'title' => 'You cannot open this page', 'message' => $text])