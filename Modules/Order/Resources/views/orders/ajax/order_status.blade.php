    
    
    @foreach ($viewModel->orderStatuses() as $status)
         <option @if ($order->order_status_id == $status->id) selected @endif value="{{ $status->id }}">{{ $status->title }}
         </option>
     @endforeach
