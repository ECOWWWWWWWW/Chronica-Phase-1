@extends('layouts.app')

@section('fullwidth', true)

@section('content')
    <div class="w-full h-screen bg-gray-100">
        <div id="onlyoffice-editor" style="width: 100%; height: 100vh;"></div>
    </div>

    <script src="{{ config('onlyoffice.document_server_url') }}/web-apps/apps/api/documents/api.js"></script>

    <script>
        const config = @json($config);

        window.docEditor = new DocsAPI.DocEditor("onlyoffice-editor", config);
    </script>
@endsection