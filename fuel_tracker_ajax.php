<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Malaysia Fuel Price History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .main-card { border: none; border-radius: 15px; }
        .price-box { padding: 20px; border-radius: 10px; background: #fff; border: 1px solid #eee; transition: 0.3s; }
        .price-box:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .label-text { font-size: 0.9rem; color: #6c757d; font-weight: 600; text-uppercase; }
        .price-val { font-size: 1.8rem; font-weight: 700; display: block; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow main-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0 text-primary"><i class="bi bi-fuel-pump-fill"></i> Fuel Price History</h4>
                        
                        <div class="d-flex align-items-center">
                            <label class="me-2 fw-bold">Select Year:</label>
                            <select id="yearSelect" class="form-select w-auto" onchange="filterByYear()">
                                </select>
                        </div>
                    </div>

                    <div id="loader" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2">Connecting to data.gov.my...</p>
                    </div>

                    <div id="fuel-content" style="display: none;">
                        <div class="text-center mb-4">
                            <span class="badge bg-light text-dark border p-2">
                                <i class="bi bi-calendar3"></i> Data for: <span id="display-date" class="fw-bold">-</span>
                            </span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="price-box text-center">
                                    <span class="label-text">RON 95</span>
                                    <span id="ron95" class="price-val text-success">RM 0.00</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="price-box text-center">
                                    <span class="label-text">RON 97</span>
                                    <span id="ron97" class="price-val text-primary">RM 0.00</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="price-box text-center">
                                    <span class="label-text">DIESEL</span>
                                    <span id="diesel" class="price-val text-warning">RM 0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white text-center py-3">
                    <small class="text-muted">Data source: Official API Data Catalogue - Malaysia</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let fuelData = []; // Variable to store global data

    document.addEventListener("DOMContentLoaded", fetchFuelData);

    function fetchFuelData() {
        const apiUrl = 'https://api.data.gov.my/data-catalogue?id=fuelprice';

        fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                fuelData = data; // Store API response
                
                populateYearDropdown(data); // Create dropdown options
                displayData(data[data.length - 1]); // Display most recent by default
                
                document.getElementById('loader').style.display = 'none';
                document.getElementById('fuel-content').style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('loader').innerHTML = '<p class="text-danger">Failed to fetch data.</p>';
                Swal.fire('Connection Error', 'Could not reach data.gov.my', 'error');
            });
    }

    // Function to extract unique years from data
    function populateYearDropdown(data) {
        const yearSelect = document.getElementById('yearSelect');
        const years = [...new Set(data.map(item => item.date.split('-')[0]))]; // Get unique years
        
        // Populate dropdown in descending order
        years.reverse().forEach(year => {
            let option = document.createElement('option');
            option.value = year;
            option.text = year;
            yearSelect.appendChild(option);
        });
    }

    // Function to filter and display data when year changes
    function filterByYear() {
        const selectedYear = document.getElementById('yearSelect').value;
        
        // Find the latest entry for the selected year
        const filtered = fuelData.filter(item => item.date.startsWith(selectedYear));
        const latestForYear = filtered[filtered.length - 1];
        
        if(latestForYear) {
            displayData(latestForYear);
        }
    }

    // UI Update Helper
    function displayData(item) {
        document.getElementById('ron95').innerText = `RM ${item.ron95}`;
        document.getElementById('ron97').innerText = `RM ${item.ron97}`;
        document.getElementById('diesel').innerText = `RM ${item.diesel}`;
        document.getElementById('display-date').innerText = item.date;
    }
</script>

</body>
</html>