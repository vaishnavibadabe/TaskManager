<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ config('app.name', 'Dashboard') }}</title>

  <!-- CSS & Libraries -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">

  @vite(['resources/css/app.css','resources/js/app.js','resources/js/task.js', 'resources/js/user.js', 'resources/js/teams.js','resources/js/project.js'])

  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="userid" content="{{auth()->id()}}">

  <style>
    body {
      padding-top: 56px;
    }

    .sidebar {
      position: fixed;
      top: 56px;
      left: 0;
      width: 220px;
      height: 100%;
      background-color: #343a40;
      padding-top: 20px;
      transition: all 0.3s;
      z-index: 1000;
      overflow-y: auto;
    }

    .sidebar.collapsed {
      width: 60px;
    }

    .sidebar .nav-link {
      color: #fff;
      padding: 12px 20px;
      display: flex;
      align-items: center;
    }

    .sidebar .nav-link i {
      margin-right: 10px;
    }

    .sidebar.collapsed .nav-link span {
      display: none;
    }

    .main-content {
      margin-left: 220px;
      transition: all 0.3s;
    }

    .main-content.collapsed {
      margin-left: 60px;
    }

    #toggleSidebar {
      border: none;
      background: none;
      font-size: 20px;
      color: white;
    }

    /* Chat styles (unchanged from your original) */
    #chat-window {
      width: 350px;
      background-color: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      position: fixed;
      bottom: 20px;
      right: 20px;
      display: none;
      flex-direction: column;
      z-index: 1050;
    }

    #chat-header {
      background-color: #007bff;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 16px;
    }

    #chat-messages {
      height: 300px;
      overflow-y: auto;
      padding: 16px;
      border-bottom: 1px solid #ccc;
    }

    #chat-input-container {
      display: flex;
      padding: 12px;
      background-color: #f9f9f9;
    }

    #chat-input {
      flex: 1;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    #chat-send {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      margin-left: 8px;
      cursor: pointer;
    }

    #chat-send:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body data-theme="{{ session('theme', 'light') }}">

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{route('dashboard')}}" title="Dashboard">
          <i class="fa-solid fa-gauge"></i> <span>Dashboard</span>
        </a>
      </li>
      @if(userHasRole('Admin'))
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('user') ? 'active' : '' }}" href="{{ route('user') }}" title="Users">
          <i class="fas fa-users"></i> <span>Users</span>
        </a>
      </li>
      @endif
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('task') ? 'active' : '' }}" href="{{ route('task') }}" title="Task">
          <i class="fas fa-list-check"></i> <span>Task</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('team') ? 'active' : '' }}" href="{{route('team')}}" title="Team">
          <i class="fas fa-users"></i> <span>Team</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('project') ? 'active' : '' }}" href="{{ route('project') }}" title="Projects">
          <i class="fas fa-project-diagram"></i> <span>Projects</span>
        </a>
      </li>
      {{-- <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('time-track') ? 'active' : '' }}" href="{{route('time-track')}}" title="Time Tracking">
          <i class="fas fa-clock"></i> <span>Time Tracking</span>
        </a>
      </li> --}}
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('calendar') ? 'active' : '' }}" href="{{route('calendar')}}" title="Calendar">
          <i class="fas fa-calendar-alt"></i> <span>Calendar</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reports') ? 'active' : '' }}" href="{{route('reports')}}" title="Reports">
          <i class="fas fa-chart-line"></i> <span>Reports</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('notification') ? 'active' : '' }}" href="{{route('notification')}}" title="Notifications">
          <i class="fas fa-bell"></i> <span>Notifications</span>
        </a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle {{ request()->routeIs('setting') ? 'active' : '' }}" href="#" id="settingsDropdown" role="button" data-bs-toggle="dropdown">
          <i class="fas fa-cog"></i> <span>Settings</span>
        </a>
        <ul class="dropdown-menu" aria-labelledby="settingsDropdown">
          <li><a class="dropdown-item" href="{{ route('setting') }}">General Settings</a></li>
          <li><a class="dropdown-item" href="{{ route('setting.notifications') }}">Notification Settings</a></li>
          <li><a class="dropdown-item" href="#">User Preferences</a></li>
          <li><a class="dropdown-item" href="#">System Settings</a></li>
        </ul>
      </li>
     <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('masters') ? 'active' : '' }}" href="{{route('masters')}}" title="masters">
         <i class="fas fa-sliders-h"></i><span>Configure Masters</span>
        </a>
      </li>

      
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('logout') ? 'active' : '' }}" href="#" title="Logout">
          <i class="fa-solid fa-right-to-bracket"></i> <span>Logout</span>
        </a>
      </li>
      
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content" id="main-content">
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" style="background-color:#002147cf">
      <button id="toggleSidebar"><i class="fas fa-bars" style="margin-left: 20px"></i></button>
      {{-- <a class="navbar-brand ms-3 text-white fw-bold" href="#">Task Manager</a> --}}
      <div class="ms-2" style="font-family: 'Poppins', sans-serif; font-size: 28px; font-weight: 600; color: gold; ">
        <span style="color: #ffffff;">Work</span>Board
      </div>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
         <li class="nav-item position-relative notification-bell">
            <a class="nav-link text-white position-relative p-0" href="#">
                <i class="fa fa-bell fs-5 text-warning {{ auth()->user()->unreadNotifications->count() ? 'bell-pulse' : '' }}"></i>
                
                @if(auth()->user()->unreadNotifications->count())
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                @endif
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="notificationDropdown">
              <li class="dropdown-header fw-bold text-danger">Notifications</li>
              @forelse(auth()->user()->unreadNotifications as $notification)
                  <li>
                      <a href="{{ route('notifications.read', $notification->id) }}" class="dropdown-item small">
                          <strong>{{ $notification->data['title'] ?? 'New Notification' }}</strong><br>
                          <span class="text-muted small">{{ $notification->data['message'] ?? '' }}</span>
                      </a>
                  </li>
              @empty
                  <li><span class="dropdown-item text-muted">No new notifications</span></li>
              @endforelse
              <li><hr class="dropdown-divider"></li>
              <li>
                  <a href="{{ route('notifications.readAll') }}" class="dropdown-item text-center text-primary small">Mark all as read</a>
              </li>
          </ul>
        </li>

          {{-- <li class="nav-item"><a class="nav-link text-white" href="#">Logout</a></li> --}}
          {{-- <li class="nav-item"><a class="nav-link me-4" href="#" style="color: white"><i class="fa-solid fa-arrow-right-from-bracket"></i></a></li> --}}
      
          <li class="nav-item">
            <a class="nav-link text-white" href="#" id="themeToggle" title="Toggle Theme">
              <i class="fa-solid fa-moon"></i>
            </a>
          </li>
          <li class="nav-item dropdown me-2">
            <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa-solid fa-user-circle"></i> {{ auth()->user()->name ?? 'User' }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
              <li><a class="dropdown-item" href="#">Profile</a></li>
              <li><a class="dropdown-item" href="#">Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
    <div class="notification"></div>
    


    <!-- Content Section -->
    <div class="container-fluid pt-4 mt-2">
      @yield('content')
    </div>

    <!-- Chat -->
    <div id="chat-icon" onclick="toggleChat()" class="actions">
      <img src="{{ asset('images/chat.jpg') }}" alt="Chat Icon" width="75" height="50">
      <span id="chat-tooltip">Chat with Team</span>
    </div>
    <div id="chat-window">
      <div id="chat-header">
        <h3>Chat</h3>
        <span id="chat-close" onclick="closeChat()">&times;</span>
      </div>
      <div id="chat-messages"></div>
      <div id="chat-input-container">
        <input type="text" id="chat-input" placeholder="Type a message..." />
        <button id="chat-send" onclick="sendMessage()">Send</button>
      </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-light">
      <div class="text-center">
        <span class="text-muted">© 2024 {{ config('app.name', 'My Dashboard') }}. All rights reserved.</span>
      </div>
    </footer>
  </div>

  <!-- JS Libraries -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  {{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> --}}


  <!-- Custom JS -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const toggleBtn = document.getElementById('toggleSidebar');
      const sidebar = document.getElementById('sidebar');
      const mainContent = document.getElementById('main-content');

      toggleBtn.addEventListener('click', function () {
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('collapsed');
      });
    });

    function sendMessage() {
      const input = document.getElementById('chat-input');
      const message = input.value.trim();
      if (message === '') return;
      const chatMessages = document.getElementById('chat-messages');
      const messageDiv = document.createElement('div');
      messageDiv.textContent = message;
      messageDiv.style.marginBottom = '10px';
      messageDiv.style.padding = '10px';
      messageDiv.style.backgroundColor = '#e1f5fe';
      messageDiv.style.borderRadius = '8px';
      chatMessages.appendChild(messageDiv);
      input.value = '';
      chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function closeChat() {
      document.getElementById('chat-window').style.display = 'none';
    }

    function toggleChat() {
      const chatWindow = document.getElementById("chat-window");
      chatWindow.style.display = (chatWindow.style.display === 'none' || chatWindow.style.display === '') ? 'flex' : 'none';
    }
    // document.addEventListener('DOMContentLoaded', function () {
    //     let calendarEl = document.getElementById('calendar');

    //     if (!calendarEl) {
    //         console.error('Calendar container not found!');
    //         return;
    //     }

    //     let calendar = new FullCalendar.Calendar(calendarEl, {
    //         initialView: 'dayGridMonth',
    //         headerToolbar: {
    //             left: 'prev,next today',
    //             center: 'title',
    //             right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
    //         },
    //         height: "auto",
    //         events: [
    //             { title: 'All Day Event', start: '2025-04-01' },
    //             { title: 'Meeting', start: '2025-04-14T10:30:00' },
    //             { title: 'Conference', start: '2025-04-14', end: '2025-04-16' }
    //         ]
    //     });

    //     calendar.render();
    // });
    // document.addEventListener('DOMContentLoaded', function () {
    //     // Static Data for Task Status Distribution (Updated with More Realistic Data)
    //     new Chart(document.getElementById('taskStatusChart'), {
    //         type: 'pie',
    //         data: {
    //             labels: ['Completed', 'Pending', 'Overdue', 'In Progress', 'On Hold'],
    //             datasets: [{
    //                 data: [55, 25, 10, 5, 5],  // Static data representing task distribution
    //                 backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#17a2b8', '#6c757d'],  // Custom color palette
    //             }]
    //         }
    //     });

    //     // Static Data for Task Trends (Updated with More Realistic Data)
    //     new Chart(document.getElementById('taskTrendsChart'), {
    //         type: 'line',
    //         data: {
    //             labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'], // Static months
    //             datasets: [{
    //                 label: 'Tasks Completed',
    //                 data: [120, 150, 180, 200, 250],  // Static task completion data showing growth
    //                 fill: false,
    //                 borderColor: '#28a745',  // Green for completed tasks
    //                 tension: 0.1
    //             },
    //             {
    //                 label: 'Tasks Pending',
    //                 data: [60, 50, 40, 30, 20],  // Static task pending data showing reduction
    //                 fill: false,
    //                 borderColor: '#ffc107',  // Yellow for pending tasks
    //                 tension: 0.1
    //             }]
    //         }
    //     });
    // });
  </script>
</body>
</html>
