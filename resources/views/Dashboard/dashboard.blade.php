@extends('layouts.app')

@section('content')

<div class="container">
    <!-- Dashboard Header -->
    <div class="row">
        <div class="col-md-12 text-center">
            <h1 class="fw-bold" style="color: #0D1B2A; font-size: 2.5rem;">Dashboard Overview</h1>
            <p class="text-muted" style="font-size: 1.2rem;">Get insights into your tasks, projects, and performance.</p>
          
            
        </div>
    </div>

    <!-- Cards Section -->
    <div class="row mt-4">
        @php
            $cards = [
                ['title' => 'Total Tasks', 'icon' => 'fa-tasks', 'color' => '#1EAE98', 'count' => 200, 'btn' => 'success', 'desc' => 'Assigned Tasks'],
                ['title' => 'Completed Projects', 'icon' => 'fa-project-diagram', 'color' => '#FF7A5A', 'count' => 150, 'btn' => 'danger', 'desc' => 'Completed Projects'],
                ['title' => 'Active Users', 'icon' => 'fa-users', 'color' => '#735DFF', 'count' => 3200, 'btn' => 'primary', 'desc' => 'Users Engaged'],
                ['title' => 'Revenue', 'icon' => 'fa-dollar-sign', 'color' => '#FFC107', 'count' => 45000, 'btn' => 'warning', 'desc' => 'This Month', 'is_money' => true],
                ['title' => 'Pending Approvals', 'icon' => 'fa-clock', 'color' => '#FF9A3C', 'count' => 50, 'btn' => 'warning', 'desc' => 'Requests Pending'],
                ['title' => 'Support Tickets', 'icon' => 'fa-headset', 'color' => '#1E90FF', 'count' => 120, 'btn' => 'primary', 'desc' => 'Open Tickets'],
                ['title' => 'Notifications', 'icon' => 'fa-bell', 'color' => '#FF4560', 'count' => 35, 'btn' => 'danger', 'desc' => 'Unread Alerts'],
                ['title' => 'Productivity', 'icon' => 'fa-chart-line', 'color' => '#28A745', 'count' => 325, 'btn' => 'success', 'desc' => 'Efficiency Level'],

            ];
        @endphp

        @foreach ($cards as $card)
            <div class="col-md-3 mb-4">
                <div class="card custom-card text-center">
                    <div class="card-body">
                        <div class="icon-badge" style="background-color: {{ $card['color'] }};">
                            <i class="fas {{ $card['icon'] }} text-white fs-4"></i>
                        </div>
                        <h5 class="fw-bold" style="color: #0D1B2A;">{{ $card['title'] }}</h5>
                        <h3 class="fw-bold count-up"
                            data-target="{{ $card['count'] }}"
                            style="color: {{ $card['color'] }};">
                            {{ isset($card['is_money']) ? '$0' : '0' }}
                        </h3>
                        <p class="text-muted">{{ $card['desc'] }}</p>
                        <a href="#" class="btn btn-outline-{{ $card['btn'] }} w-100 rounded-pill">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="container mt-5">
            <div class="d-flex flex-wrap gap-4 justify-content-between">
        
                <!-- Top Performer Section -->
                <div class="flex-grow-1 flex-shrink-0" style="min-width: 300px; max-width: 32%;">
                    <div class="dashboard-card text-center p-4 shadow-sm border rounded">
                        <img src="https://i.pravatar.cc/100?img=12" alt="Top Performer" class="rounded-circle mb-3" width="90" height="90">
                        <h5 class="dashboard-label mb-1">Top Performer of the Month</h5>
                        <h4 class="fw-bold" style="color: #0D1B2A;">Anjali Sharma</h4>
                        <p class="text-muted mb-2">Senior Developer • Task Completion: <strong>98%</strong></p>
                        <div class="progress w-75 mx-auto mb-3">
                            <div class="progress-bar bg-success" style="width: 98%;">98%</div>
                        </div>
                        <span class="badge bg-success rounded-pill px-3 py-2">Excellent Performance</span>
                    </div>
                </div>
        
                <!-- Recent Activity -->
                <div class="flex-grow-1 flex-shrink-0" style="min-width: 300px; max-width: 40%;">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white fw-bold">Recent Activities</div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">✅ John completed "Client Onboarding" task <span class="text-muted float-end">2 hours ago</span></li>
                                <li class="list-group-item">📝 Priya commented on "Design Mockups" <span class="text-muted float-end">4 hours ago</span></li>
                                <li class="list-group-item">📁 Raj uploaded files for "Q2 Report" <span class="text-muted float-end">Today</span></li>
                                <li class="list-group-item">🎯 Aman completed "Marketing Plan" <span class="text-muted float-end">Yesterday</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
        
                <!-- Weekly Highlights -->
                <div class="flex-grow-1 flex-shrink-0" style="min-width: 250px; max-width: 25%;">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white fw-bold">Weekly Highlights</div>
                        <div class="card-body">
                            <p>📈 Highest Revenue Day: <strong>$10,200</strong></p>
                            <p>🚀 Most Completed Tasks: <strong>52</strong></p>
                            <p>🎉 Fastest Task Completion: <strong>2 hours</strong></p>
                            <p>💡 New Ideas Added: <strong>7</strong></p>
                        </div>
                    </div>
                </div>
        
            </div>
        </div>
</div>
</div>
</div>

<!-- Count-Up Animation -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const counters = document.querySelectorAll('.count-up');
        counters.forEach(counter => {
            const updateCount = () => {
                const target = parseInt(counter.getAttribute('data-target'));
                const isPercent = counter.innerText.includes('%');
                const isMoney = counter.innerText.includes('$');
                const count = parseInt(counter.innerText.replace(/[^\d]/g, ''));
                const speed = 200;
                const increment = target / speed;

                if (count < target) {
                    let value = Math.ceil(count + increment);
                    counter.innerText = `${isMoney ? '$' : ''}${value}${isPercent ? '%' : ''}`;
                    setTimeout(updateCount, 10);
                } else {
                    counter.innerText = `${isMoney ? '$' : ''}${target}${isPercent ? '%' : ''}`;
                }
            };
            updateCount();
        });
    });
</script>

@endsection
