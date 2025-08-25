<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iris Flower Classifier</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <!-- Card -->
            <div class="card shadow-sm">
                <div class="card-header text-center bg-primary text-white">
                    <h3>Iris Flower Classifier</h3>
                </div>
                <div class="card-body">

                    <!-- Form -->
                    <form action="{{ route('iris_predict') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="sepal_length" class="form-label">Sepal Length (cm)</label>
                            <input type="number" step="0.1" class="form-control" name="sepal_length" id="sepal_length" placeholder="e.g. 5.1" required>
                        </div>
                        <div class="mb-3">
                            <label for="sepal_width" class="form-label">Sepal Width (cm)</label>
                            <input type="number" step="0.1" class="form-control" name="sepal_width" id="sepal_width" placeholder="e.g. 3.5" required>
                        </div>
                        <div class="mb-3">
                            <label for="petal_length" class="form-label">Petal Length (cm)</label>
                            <input type="number" step="0.1" class="form-control" name="petal_length" id="petal_length" placeholder="e.g. 1.4" required>
                        </div>
                        <div class="mb-3">
                            <label for="petal_width" class="form-label">Petal Width (cm)</label>
                            <input type="number" step="0.1" class="form-control" name="petal_width" id="petal_width" placeholder="e.g. 0.2" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Predict Species</button>
                    </form>

                    <!-- Result -->
                    @if(session('species'))
                        <div class="alert alert-success text-center mt-4" role="alert">
                            Predicted Species: <strong>{{ session('species') }}</strong>
                        </div>
                    @endif

                </div>
            </div>
            <!-- /Card -->

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
