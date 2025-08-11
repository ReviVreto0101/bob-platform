@extends('business.layouts.master')
@section('content')
<div class="row desktop">
    <!-- Card 1 -->
    <div class="col-md-4">
        <div class="card shadow-sm info-card-dashboard">
            <div class="card-body text-center d-flex align-items-center">
                <span class="text-percentage">0%</span>
                <img src="{{ asset('assets/images/umbrella-dashboard.png') }}" alt="icon">
                <div>
                    <h5 class="card-title-info">Rezervimet sot</h5>
                    <p class="card-text-info">0.00 ALL</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Card 2 -->
    <div class="col-md-4">
        <div class="card shadow-sm info-card-dashboard">
            <div class="card-body text-center d-flex align-items-center">
                <span class="text-percentage">0%</span>
                <img src="{{ asset('assets/images/umbrella-dashboard.png') }}" alt="icon">
                <div>
                    <h5 class="card-title-info">Kliente sot</h5>
                    <p class="card-text-info">0</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Card 3 -->
    <div class="col-md-4">
        <div class="card shadow-sm info-card-dashboard">
            <div class="card-body text-center d-flex align-items-center">
                <span class="text-percentage">0%</span>
                <img src="{{ asset('assets/images/umbrella-dashboard.png') }}" alt="icon">
                <div>
                    <h5 class="card-title-info">Vende te lira</h5>
                    <p class="card-text-info">0</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row business-mobile telephone">
    <!-- Card 1 -->
    <div class="col-12">
        <div class="card shadow-sm info-card-dashboard-mobile">
            <div class="card-body text-center d-flex align-items-center">
                <span class="text-percentage">0%</span>
                <img src="{{ asset('assets/images/umbrella-dashboard.png') }}" alt="icon">
                <div>
                    <h5 class="card-title-info">Rezervimet sot</h5>
                    <p class="card-text-info">0.00 ALL</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Card 2 -->
    <div class="col-6">
        <div class="card shadow-sm info-card-dashboard-mobile">
            <div class="card-body text-center d-flex align-items-center">
                <span class="text-percentage">0%</span>
                <img src="{{ asset('assets/images/umbrella-dashboard.png') }}" alt="icon">
                <div>
                    <h5 class="card-title-info">Kliente sot</h5>
                    <p class="card-text-info">0</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Card 3 -->
    <div class="col-6">
        <div class="card shadow-sm info-card-dashboard-mobile">
            <div class="card-body text-center d-flex align-items-center">
                <span class="text-percentage">0%</span>
                <img src="{{ asset('assets/images/umbrella-dashboard.png') }}" alt="icon">
                <div>
                    <h5 class="card-title-info">Vende te lira</h5>
                    <p class="card-text-info">0</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="dashboard-section">
  <!-- Nr Total Vizitoreve -->
  <div class="total-visitors">
    <h3>Nr total i vizitoreve</h3>
    <h1>14,457</h1>
    <canvas id="visitorsGraph"></canvas> <!-- This is where the visitor graph will go -->
  </div>

  <!-- Klientet and Growth Section -->
  <div class="client-growth-section">
    <!-- Klientet -->
    <div class="clients">
        <div>
            <h3>Klientet</h3>
            <select name="Rendit nga me i riu" id="new-to-old">
            <option class="sort-option" value="iriu">Rendit nga me i riu</option>
            </select>
        </div>
      <ul>
        <li>
          <img src="/assets/images/person-image.png" alt="client-img" />
          <div class="client-info">
            <p>Delvis Kuqo</p>
            <span>Tirana</span>
          </div>
        </li>
        <li class="active">
          <img src="/assets/images/person-image.png" alt="client-img" />
          <div class="client-info">
            <p>Sophie</p>
            <span>Vore</span>
          </div>
        </li>
        <li>
          <img src="/assets/images/person-image.png" alt="client-img" />
          <div class="client-info">
            <p>Delvis Kuqo</p>
            <span>Tirana</span>
          </div>
        </li>
        <li>
          <img src="/assets/images/person-image.png" alt="client-img" />
          <div class="client-info">
            <p>Jenna Sullivan</p>
            <span>Tirana</span>
          </div>
        </li>
      </ul>
    </div>

    <!-- Growth Section -->
    <div class="growth-section">
        <div>
            <h3>Rritja</h3>
            <option class="growth-time" value="Yearly">Yearly</option>
        </div>
      <canvas id="growthGraph"></canvas> <!-- This is where the growth graph will go -->
    </div>
  </div>

  <!-- Successful Month and Year Section -->
  <div class="success-section">
    <div class="successful-month">
      <p>Muaji i suksesshem</p>
      <h3>Korrik</h3>
      <span>2023</span>
    </div>
    <div class="successful-year">
      <p>Viti i suksesshem</p>
      <h3>2023</h3>
      <span>75,457.45 ALL</span>
    </div>
  </div>
</div>


@endsection

@section('scripts')
<script>
// Visitor Graph
const visitorCtx = document.getElementById('visitorsGraph').getContext('2d');
const visitorsGraph = new Chart(visitorCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Visitors',
            data: [100, 200, 150, 300, 250, 400, 350, 450, 400, 500, 450, 600],
            borderColor: '#00c7a8',
            backgroundColor: 'rgba(0, 199, 168, 0.2)',
            borderWidth: 2,
            fill: true,
            tension: 0.3 // Smoothing curve
        }]
    },
    options: {
        responsive: true,
        scales: {
                y: {
                beginAtZero: true,
                grid: {
                    display: true // Disables y-axis grid lines
                }
                },
                x: {
                grid: {
                    display: false // You can also disable x-axis grid lines if needed
                }
                }
            },
            plugins: {
                legend: {
                display: false // Hide the legend
                }
            }
        }
});

// Growth Graph
const growthCtx = document.getElementById('growthGraph').getContext('2d');
const growthGraph = new Chart(growthCtx, {
    type: 'line',
    data: {
        labels: ['2020', '2021', '2022', '2023', '2024'],
        datasets: [{
            label: 'Growth',
            data: [30000, 70000, 40000, 60000, 90000],
            borderColor: '#00c7a8',
            backgroundColor: 'rgba(0, 199, 168, 0.2)',
            borderWidth: 2,
            fill: true,
            tension: 0.3 // Smoothing curve
        }]
    },
    options: {
        responsive: true,
        scales: {
                y: {
                beginAtZero: true,
                grid: {
                    display: true // Disables y-axis grid lines
                }
                },
                x: {
                grid: {
                    display: false // You can also disable x-axis grid lines if needed
                }
                }
            },
            plugins: {
                legend: {
                display: false // Hide the legend
                }
            }
        }
});

</script>

@endsection
