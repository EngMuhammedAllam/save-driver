
<div class="modal fade" id="show{{ $risk->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">This Is All Images</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card custom-card p-3">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            List Of Images OF Risk : {{ $risk->risk }}
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($risk->images as $image)
                            {{-- {{ asset('images/cars/' . $image->image) }} --}}

                                <div class="col-4 p-2">
                                    <img width="150" height="120" src="{{ $image->image }}" class="card-img-top" alt="..."> 
                                </div>
                                {{-- <div class="col-4 p-2">
                                    <img width="150" height="120" src="{{ asset('images/cars/' . $image->image) }}" class="card-img-top" alt="..."> 
                                </div> --}}
                                                             
                            @endforeach
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>