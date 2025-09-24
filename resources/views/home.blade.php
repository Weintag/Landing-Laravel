@extends('layouts.main')

@section('background1')
    <img src="{{ asset('storage/img/Background1.svg') }}" class="mx-auto w-full">
@endsection

@section('background2')
    <img src="{{ asset('storage/img/Background2.svg') }}" class="mx-auto w-full">
@endsection

@section('background3')
    <img src="{{ asset('storage/img/Background3.svg') }}" class="mx-auto w-full">
@endsection

@section('themetextblock')
<div id="theme" class="flex flex-col mt-6">
  <div class="m-auto text-center p-4 ">
    <h1 class="text-5xl font-racing mb-4">Theme</h1>
    <p class="text-black-1000 text-2xl max-w-4xl">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
      Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
      Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
      Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </p>
  </div>
</div>
@endsection

@section('BlockContainer1')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto rounded-lg p-6">
    <h1 class="text-5xl font-racing mb-4">No More Heroes</h1>
    <div class="flex flex-row">
    <p class="text-black-1000 text-2xl text-left basis-128">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
      Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
      Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
      Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </p>
    <img src="{{ asset('storage/img/Block1.svg') }}" class="basis-128 hidden lg:flex">
  </div>
  </div>
</div>
@endsection

@section('BlockContainer2')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto rounded-lg p-6">
    <h1 class="text-5xl font-racing mb-4 mr-10 text-right">Lollipop Chainsaw</h1>
    <div class="flex flex-row">
    <img src="{{ asset('storage/img/Block2.svg') }}" class="basis-128 hidden lg:flex">
    <p class="text-black-1000 text-2xl text-right basis-128">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
      Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
      Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
      Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </p>
  </div>
  </div>
</div>
@endsection

@section('BlockContainer3')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto rounded-lg p-6">
    <h1 class="text-5xl font-racing mb-4">Killer7</h1>
    <div class="flex flex-row">
    <p class="text-black-1000 text-2xl text-left basis-128">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
      Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
      Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
      Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </p>
    <img src="{{ asset('storage/img/Block3.svg') }}" class="basis-128 hidden lg:flex">
  </div>
  </div>
</div>
@endsection

@section('infotextblock')
<div id="info" class="flex flex-col mt-6">
  <div class="m-auto text-center p-4 ">
    <h1 class="text-5xl font-racing mb-4">Info</h1>
    <p class="text-black-1000 text-4xl max-w-4xl">
      Lorem Ipsum
    </p>
  </div>
</div>
@endsection

@section('infomaincontent')
<div class="container mx-auto px-4 py-8">
  <div class="flex flex-row">
    <div class="max-w-6xl mx-auto rounded-lg p-6">
    <h1 class="text-5xl font-racing mb-4 text-center">Shadow of the Damned</h1>
    <p class="text-black-1000 text-2xl text-left basis-128">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
      Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
      Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
      Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </p>
  </div>
  <div class="max-w-6xl mx-auto rounded-lg p-6">
    <h1 class="text-5xl font-racing mb-4 text-center">Romeo is a Deadman</h1>
    <p class="text-black-1000 text-2xl text-left basis-128">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
      Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
      Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
      Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </p>
  </div>
  </div>
  <div class="flex flex-row">
    <div class="max-w-6xl mx-auto rounded-lg p-6">
    <h1 class="text-5xl font-racing mb-4 text-center">Killer is Dead</h1>
    <p class="text-black-1000 text-2xl text-left basis-128">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
      Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
      Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
      Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </p>
  </div>
  <div class="max-w-6xl mx-auto rounded-lg p-6">
    <h1 class="text-5xl font-racing mb-4 text-center">Travis Strikers Again: No More Heroes</h1>
    <p class="text-black-1000 text-2xl text-left basis-128">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
      Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
      Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
      Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </p>
  </div>
  </div>
</div>
@endsection

@section('abouttextblock')
<div id="about" class="flex flex-col mt-6">
  <div class="m-auto text-center p-4 ">
    <h1 class="text-5xl font-racing mb-4">About</h1>
    <p class="text-black-1000 text-4xl max-w-4xl">
      Lorem Ipsum
    </p>
  </div>
</div>
@endsection

@section('aboutmaincontent')
<div class="container mx-auto mt-8 mb-20">
  <div class="flex flex-row">
    <div class="mx-auto p-6">
    <img src="{{ asset('storage/img/AboutBlock1.svg') }}">
  </div>
  <div class="mx-auto p-6">
    <img src="{{ asset('storage/img/AboutBlock2.svg') }}">
  </div>
  </div>
  <div class="flex flex-row">
    <div class="mx-auto p-6">
    <img src="{{ asset('storage/img/AboutBlock3.svg') }}">
  </div>
  <div class="mx-auto p-6">
    <img src="{{ asset('storage/img/AboutBlock4.svg') }}">
  </div>
  </div>
</div>
@endsection





