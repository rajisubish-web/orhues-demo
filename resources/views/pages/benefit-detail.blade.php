@extends('layouts.app')

@section('title', $benefit->title)

@section('content')
    @include('components.benefit-detail', [
        'benefit'         => $benefit,
        'relatedBenefits' => $relatedBenefits,
        'pageSections'    => $pageSections,
        'highlightCards'  => $highlightCards,
    ])
@endsection
