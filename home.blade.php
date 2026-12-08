@extends('shablon.layout')
@section('asosiy_qism')
<div class="bg-light container shadow-lg px-4">
  <h2 class="text-info display-6 my-4">Short Introduction</h2>
  @if ($profile)
    @if (filled($profile->photo))
      <img src="{{ asset('storage/'.$profile->photo) }}" alt="{{ $profile->name }}" class="rounded shadow float-start me-4 mb-3 home_img" />
    @endif
    <div class="matn_soha">
      <p><b>{{ $profile->name }}</b>@if (filled($profile->position)) — {{ $profile->position }}@endif</p>
      @if (filled($profile->short_intro))
        <p style="white-space: pre-line">{{ $profile->short_intro }}</p>
      @endif
      <p>Publications recorded in this portfolio: <b>{{ $jami }}</b>.
        Of these, <b>{{ $scopus }}</b> are marked as indexed in Scopus.</p>
      @if (filled($profile->student_email) || filled($profile->research_email) || filled($profile->university_email))
        <p><b>Email addresses:</b><br />
          @if (filled($profile->student_email)) For information exchange regarding students and the educational process: <b>{{ $profile->student_email }}</b>;<br /> @endif
          @if (filled($profile->research_email)) For contact regarding scientific research: <b>{{ $profile->research_email }}</b>;<br /> @endif
          @if (filled($profile->university_email)) University email address: <b>{{ $profile->university_email }}</b><br /> @endif
        </p>
      @endif
    </div>
  @else
    <p>No profile information is available yet.</p>
  @endif
  <div class="clearfix"></div>
</div>
@endsection
