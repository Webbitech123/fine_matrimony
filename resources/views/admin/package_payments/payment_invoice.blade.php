@extends('admin.layout.app')
@section('content')

<div class="page-wrapper">
	<div class="page-content">
		
    <div class="container">
        <div class="card z-depth-2-top mt-4 mb-4">
            <div class="card-body">
                <div class="print" id="printableArea">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="row gutters-5">
                                <div class="col text-center text-md-left">
                                    <h2>Invoice</h2>
                                </div>
                                <div class="col-md-7 text-right">
                                    <h3>Purchase Code : {{ $payment->payment_code }}</h3>
                                </div>
                            </div>
                            <hr>
                            <div class="col-sm-12">
                                <strong>Purchase Date:</strong> {{ $payment->created_at }}
                            </div>
                            <br>
                            <div class="col-sm-12">
                                <strong>Billed To,</strong><br>
                                @if($payment->user != null)
                                  <b>Name:</b> {{ $payment->user->name }}
                                  <br>
                                  <b>Email:</b> {{ $payment->user->email }}
                                  <br>
                                  <b>Phone:</b> {{ $payment->user->phone }}
                                @endif
                            </div>
                            <br>
                            <div class="col-sm-6">
                            <strong>Payment Method: </strong>
                                @if($payment->payment_method == "manual_payment")
                                {{ $payment->custom_payment_name }}
                                @else
                                {{ ucwords($payment->payment_method) }}
                                @endif
                                <br>
                            <strong>Payment Status: </strong>{{ $payment->payment_status }}
                            </div>
                            <br>
                        </div>
                    </div>
                    <div class="row pt-5">
                    	<div class="col-md-12">
                        <h5><b>Purchase Summary</b></h5>
                    		<div class="card">
                    			<div class="card-body">
                    				<div class="table-responsive">
                                  <table class="table table-bordered">
                                  <thead>
                                      <tr>
                                      <td><strong>Item</strong></td>
                                      <td class="text-center"><strong>Price</strong></td>
                                      </tr>
                                  </thead>
                                  <tbody>
                                  <tr>
                                  <td>
                                    Package Name: 
                                    @if($payment->package != null)
                                      {{ $payment->package->name }}
                                    @endif
                                  </td>
                                  <td class="text-center">{{ round($payment->amount, 2) }}</td>
                                  </tr>
                                      <tr>
                                      <td class="text-right"><strong>Total</td>
                                      <td class="text-center">{{ round($payment->amount, 2) }}</td>
                                      </tr>
                                  </tbody>
                    					</table>
                    				</div>
                    			</div>
                    		</div>
                    	</div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="text-center mt-5 mb-3">
                            <button type="button" class="btn btn-primary btn-sm" onclick="printDiv('printableArea')"><i class="las la-print"></i> Print</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    </div>
    </div>
@endsection

<script type="text/javascript">
    function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;
     document.body.innerHTML = printContents;
     window.print();
     document.body.innerHTML = originalContents;
    }
</script>
