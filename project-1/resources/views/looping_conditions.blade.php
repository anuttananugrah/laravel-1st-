
<!-- for each contion for accessing elements from a collection one by one maner -->

@foreach ($items as $item)
<p>{{$item}}</p>


<!-- for contions  -->

@for ($i=1;$i<=10;$i++)

<p>{{$i}}</p>
@endfor


<!-- if condtions  -->

@if ($item == 'apple')

<p>true</p>

@elseif ($item == "car")
<p>not car in list</p>

@endif

@endforeach