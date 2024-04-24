@if(!empty($resource->airport->name))
    {{$resource->airport->name}} •
@endif

@if(!empty($resource->terminal))
    {{$resource->terminal}} •
@endif

@if(!empty($resource->location))
    {{$resource->location}} •
@endif

@if(!empty($resource->schedule))
    {{$resource->schedule}}
@endif
