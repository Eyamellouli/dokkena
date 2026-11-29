@extends('layouts.admin')

@section('title', $message->subject)

@section('actions')
    <a href="{{ route('admin.message.index') }}" class="btn btn-light">Retour aux messages</a>
@endsection

@section('content')
    <div class="card" style="max-width: 820px;">
        <div class="card-body">
            <dl class="details">
                <dt>De</dt>
                <dd>{{ $message->name }} · <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd>
                <dt>Reçu le</dt>
                <dd>{{ $message->created_at->format('d/m/Y à H:i') }}</dd>
                <dt>Message</dt>
                <dd class="mb-0" style="white-space: pre-line;">{{ $message->message }}</dd>
            </dl>
        </div>
    </div>
@endsection
