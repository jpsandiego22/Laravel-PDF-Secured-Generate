<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PDF GENERATE WITH SECURITY</title>
   <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.min.js"></script>
</head>
<body>
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8 p-3">
   
            <h5 class="text-center">PDF GENERATE WITH ENCRYPTION [PASSWORD & PERMISSION]</h5>
            <table class="table table-hover table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>PDF Permission</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <form action="{{ route('invoice.download', $invoice['id']) }}" method="POST">
                                @csrf
                                <td>{{ $invoice['id'] }}</td>
                                <td>{{ $invoice['customer_name'] }}</td>
                                <td>${{ number_format($invoice['total'],2) }}</td>
                                <td>
                                    @foreach($allPermissions as $key => $label)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                name="permissions[{{ $invoice['id'] }}][]" 
                                                value="{{ $key }}">
                                            <label class="form-check-label">{{ $label }}</label>

                                        </div>
                                    @endforeach
                                    <div class="form-check mt-2">
                                        <input class="form-check-input check-all" type="checkbox" 
                                            data-invoice-id="{{ $invoice['id'] }}">
                                        <label class="form-check-label font-weight-bold text-danger">Allow all</label>
                                    </div>
                                </td>
                                <td>
                                        <button type="submit" class="btn btn-danger btn-sm">Generate PDF</button>
                                </td>
                            </form>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No invoices found.</td>
                        </tr>
                    @endforelse
                   
                </tbody>
            </table>
        </div>
        <div class="col-md-2"></div>
    </div>
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.check-all').on('change', function() {
        var invoiceId = $(this).data('invoice-id');
        var isChecked = $(this).is(':checked');

        // Find all permission checkboxes in the same row
        $('input[name^="permissions[' + invoiceId + ']"]').prop('checked', isChecked);
    });
});
</script>
</html>