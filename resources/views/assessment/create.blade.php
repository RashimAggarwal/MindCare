@extends('layouts.app')

@section('content')
<section class="page-hero compact">
    <p class="eyebrow">Self assessment</p>
    <h1>Answer honestly. Get clear guidance instantly.</h1>
    <p>This screening is not a diagnosis. It is a supportive starting point for reflection and help-seeking.</p>
</section>

<form class="assessment-form" action="{{ route('assessment.store') }}" method="post">
    @csrf
    <input type="hidden" name="test_type" value="{{ $type }}">

    <div class="type-tabs">
        @foreach ($testTypes as $key => $label)
            <a class="{{ $type === $key ? 'active' : '' }}" href="{{ route('assessment.create', ['type' => $key]) }}">{{ $label }}</a>
        @endforeach
    </div>

    <label class="anonymous-box">
        <input type="checkbox" name="anonymous" value="1">
        <span>Take this assessment anonymously. The result will not be saved to your account history.</span>
    </label>

    @foreach ($questions as $key => $question)
        <fieldset class="question-card">
            <legend>{{ $question }}</legend>
            <div class="option-row">
                @foreach ($options as $value => $label)
                    @php($inputId = $key . '-' . $value)
                    <label class="option" for="{{ $inputId }}">
                        <input
                            id="{{ $inputId }}"
                            type="radio"
                            name="answers[{{ $key }}]"
                            value="{{ $value }}"
                            @checked((string) old("answers.{$key}") === (string) $value)
                        >
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error("answers.{$key}")
                <p class="error">Please choose one option.</p>
            @enderror
        </fieldset>
    @endforeach

    <div class="form-actions">
        <button class="button primary" type="submit">Get My Guidance</button>
        <a class="button secondary" href="{{ route('resources') }}">Need support now?</a>
    </div>
</form>
@endsection
