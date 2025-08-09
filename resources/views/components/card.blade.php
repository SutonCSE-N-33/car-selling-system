@props(['color','backgroundColor'=> 'white'])
<div  {{
        $attributes
        ->merge(['lang' => 'bn'])
        ->class("card-header
        card-text-$color card-bg-$backgroundColor")}}>
    <div {{$title->attributes->class("card-sub-header")}} >
        {{ $title }}
    </div>
    @if($slot->isEmpty())
        <p>Please Provide some content</p>
    @else
        {{$slot}}
    @endif
    <div class="card-footer">{{$footer}}</div>
</div>
