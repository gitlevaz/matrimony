<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ref Number Count</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white text-center">
                        <h3>Search Referance Number </h3>
                    </div>
                    <div class="card-body">
                        <form id="refForm">
                            @csrf
                            <div class="mb-3">
                                <label for="ref_number" class="form-label">Enter Ref Number</label>
                                <input type="text" class="form-control" id="ref_number" name="ref_number" placeholder="e.g., 323" required>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-success">Get Count</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div id="refmember" class="row justify-content-center mt-4" style="display:none;">
            <div class="col-md-6">
                <div class="alert alert-info text-center">
                    <strong>Name:</strong>  <span id="ref_member"></span>
                </div>
            </div>
        
        </div> --}}

        <div id="countResult" class="row justify-content-center mt-4" style="display:none;">
            <div class="col-md-6">
                <div class="alert alert-info text-center">
                    <strong>Count:</strong> <span id="uniqueCount"></span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-info text-center">
                    <strong>Register Count:</strong> 0
                </div>
            </div>
        </div>

        <div id="moneyResult" class="row justify-content-center mt-4" style="display:none;">
            <div class="col-md-6">
                <div class="alert alert-info text-center">
                    <strong>Earn Amont:</strong> <span id="Earn"></span>
                </div>
            </div>
        
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $('#refForm').on('submit', function(event) {
            event.preventDefault();

            let ref_number = $('#ref_number').val();
            $.ajax({
                url: '{{ route('ref.count') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    ref_number: ref_number
                },
                success: function(response) {
                    // Display the count from the JSON response
                    $('#uniqueCount').text(response.unique_count);
                    $('#ref_member').text(response.ref_member);
                    $('#Earn').text(response.ref_member + ' earned ' + (response.unique_count * 100));
                    $('#countResult').show();
                    // $('#refmember').show();
                    $('#moneyResult').show();
                },
                error: function(xhr, status, error) {
                    alert('Error: ' + error);
                }
            });
        });
    </script>
</body>
</html>
