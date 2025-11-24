<!-- modal show -->
<div class="modal fade" id="modalRenterShow{{ $renter->id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title text-info" id="staticBackdropLabel">
            <b>Detail {{ $title }}</b>
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body text-left">

        <div class="row">
            <div class="col-6">Tenant Name</div>
            <div class="col-6">: {{$renter->user->name}}</div>
        </div>

        <div class="row">
            <div class="col-6">Full Name</div>
            <div class="col-6">: {{$renter->name}}</div>
        </div>

        <div class="row">
            <div class="col-6">Phone Number</div>
            <div class="col-6">: {{$renter->phone}}</div>
        </div>

        <div class="row">
            <div class="col-6">Email</div>
            <div class="col-6">: {{$renter->email}}</div>
        </div>

        <div class="row">
            <div class="col-6">Unit</div>
            <div class="col-6">: {{$renter->property->name}}</div>
        </div>

        <div class="row">
            <div class="col-6">Start Date</div>
            <div class="col-6">: {{$renter->start_date}}</div>
        </div>

        <div class="row">
            <div class="col-6">End Date</div>
            <div class="col-6">: {{$renter->end_date}}</div>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-info" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

<!-- Modal Delete  -->
@foreach ($renters as $renter)
<div class="modal fade" id="deleteRenterModal{{ $renter->id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="deleteRenterLabel{{ $renter->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title text-danger" id="deleteRenterLabel{{ $renter->id }}">
                    <b>Delete Renter</b>
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body text-left">
                <div class="row">
                    <div class="col-6">Name</div>
                    <div class="col-6">: {{ $renter->name }}</div>
                </div>

                <div class="row">
                    <div class="col-6">Email</div>
                    <div class="col-6">: {{ $renter->email ?? '-' }}</div>
                </div>

                <div class="row">
                    <div class="col-6">Unit</div>
                    <div class="col-6">: {{ $renter->property->name }}</div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                    Cancel
                </button>

                <form action="{{ route('rentersDestroy', $renter->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <b>Delete</b>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
