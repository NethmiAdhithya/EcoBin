@extends('layouts.app')

@section('title', 'Manage Workers')

@section('content')
<div class="half-content">
    <aside class="sidebar admin-sidebar">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.routePlanning') }}">Route Planning</a></li>
            <li><a href="{{ route('admin.customers') }}">Customer Management</a></li>
            <li><a href="{{ route('admin.workers') }}" class="active">Worker Management</a></li>
            <li><a href="{{ route('admin.policies') }}">Policy management</a></li>
            <li><a href="{{ route('admin.feedbacks') }}">Feedback & Reviews</a></li>
            <li><a href="{{ route('admin.complains') }}">Complain</a></li>
            <li><a href="{{ route('admin.reports') }}">Reports</a></li>
            <li><a href="{{ route('admin.settings') }}">System Settings</a></li>
        </ul>
    </aside>

<div class="main-content">

    <h1>Manage Workers</h1>
    <p class="subtitle">List of registered workers.</p>

        <a href="{{ route('admin.workers.create') }}" class="btn btn-new-worker" style="margin-bottom: 20px;">
            Add New Worker
         </a>

        {{-- 💡 ADDED: Worker Search Form --}}
        <form action="{{ route('admin.workers') }}" method="GET" class="search-form" style="margin-bottom: 20px;">
            <input type="text" name="search" placeholder="Search worker by name or email..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Search
            </button>
            @if(request('search'))
                <a href="{{ route('admin.workers') }}" class="btn btn-secondary clear-search">
                    <i class="fas fa-times"></i> Clear Search
                </a>
            @endif
        </form>

     @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
 
        <table class="customer-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
        <tbody>
                @foreach($workers as $worker)
                <tr>
                    <td>{{ $worker->id }}</td>
                    <td>{{ $worker->name }}</td>
                    <td>{{ $worker->email }}</td>
                    <td>{{ $worker->phone ?? 'N/A' }}</td>
                    <td>{{ $worker->address }}</td>
                    <td>
                         <a href="{{ route('admin.workers.view', $worker) }}" class="btn btn-view">
                             View
                        </a>

                        <a href="{{ route('admin.workers.edit', $worker) }}" class="btn btn-edit">
                            Edit
                        </a>
 
                        <form action="{{ route('admin.workers.delete', $worker) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this worker? This action is irreversible.');">
                                Delete
                            </button>
                        </form>
                    </td>
                 </tr>
@endforeach
                @if($workers->isEmpty())
                    <tr><td colspan="6">No workers found matching your criteria.</td></tr>
                @endif
            </tbody>
        </table>
     </div>
</div>

<style>
    /* --- Add New Worker Button (Green Gradient) --- */
.btn-new-worker {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    /* Eco-friendly Green Gradient */
    background: linear-gradient(135deg, #1abc9c, #16a085); 
    color: white;
    text-decoration: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 1rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    /* Subtle Shadow */
    box-shadow: 0 4px 15px rgba(26, 188, 156, 0.4); 
}

.btn-new-worker:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(26, 188, 156, 0.6);
}

/* --- Base Styles for Action Buttons (View, Edit, Delete) --- */
.btn-view,
.btn-edit,
.btn-delete {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.85rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-right: 5px; /* Spacing between action buttons */
}

/* --- View Button (Blue Gradient) --- */
.btn-view {
    /* Info Blue Gradient */
    background: linear-gradient(135deg, #3498db, #2980b9); 
    color: white;
    box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
}

.btn-view:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.5);
}

/* --- Edit Button (Orange Gradient) --- */
.btn-edit {
    /* Warning Orange Gradient */
    background: linear-gradient(135deg, #f39c12, #e67e22); 
    color: white;
    box-shadow: 0 2px 8px rgba(243, 156, 18, 0.3);
}

.btn-edit:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(243, 156, 18, 0.5);
}

/* --- Delete Button (Red Gradient) --- */
.btn-delete {
    /* Danger Red Gradient */
    background: linear-gradient(135deg, #e74c3c, #c0392b); 
    color: white;
    box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
}

.btn-delete:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(231, 76, 60, 0.5);
}

/* --- Search Form Styles (Reusing for consistency) --- */
.search-form {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
    align-items: center;
}

.search-form input[type="text"] {
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
    flex-grow: 1;
    max-width: 300px;
}

/* Reusing 'btn-primary' (Search) and 'btn-secondary' (Clear Search) from previous response, 
   ensuring they are defined for the search form. */

/* Primary (Search) Button: Darker Green */
.btn-primary {
    background: linear-gradient(135deg, #2ecc71, #27ae60); 
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    transform: translateY(-1px);
}

/* Secondary (Clear Search) Button: Yellow/Amber */
.btn-secondary.clear-search {
    background: linear-gradient(135deg, #f1c40f, #f39c12); 
    color: #333;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.btn-secondary.clear-search:hover {
    background: linear-gradient(135deg, #f39c12, #f1c40f);
    transform: translateY(-1px);
}
/* Add New Worker Button */
.btn-new-worker {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #2e8b57, #34a853);
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 3px 10px rgba(46, 139, 87, 0.3);
    position: relative;
    overflow: hidden;
}

.btn-new-worker::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.btn-new-worker:hover::before {
    left: 100%;
}

.btn-new-worker:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(46, 139, 87, 0.4);
}

/* View Button */
.btn-view {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1e88e5, #64b5f6);
    color: white;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.75rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(30, 136, 229, 0.3);
    min-width: 50px;
}

.btn-view:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(30, 136, 229, 0.4);
    background: linear-gradient(135deg, #1976d2, #42a5f5);
}

/* Edit Button */
.btn-edit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #ff9800, #ffb74d);
    color: white;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.75rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(255, 152, 0, 0.3);
    min-width: 50px;
}

.btn-edit:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(255, 152, 0, 0.4);
    background: linear-gradient(135deg, #f57c00, #ffa726);
}

/* Delete Button */
.btn-delete {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f44336, #ef5350);
    color: white;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.75rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(244, 67, 54, 0.3);
    min-width: 50px;
    position: relative;
    overflow: hidden;
}

.btn-delete::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.3s ease;
}

.btn-delete:hover::before {
    left: 100%;
}

.btn-delete:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(244, 67, 54, 0.4);
    background: linear-gradient(135deg, #e53935, #e57373);
}

/* Button Container Spacing */
td form {
    display: inline-block;
    margin: 0 2px;
}

/* Ensure buttons stay on same line */
td {
    white-space: nowrap;
}

/* Alert Styles */
.alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background: #d4f4e0;
    color: #155724;
    border: 1px solid #2e8b57;
}

.alert-danger {
    background: #ffe6e6;
    color: #721c24;
    border: 1px solid #f44336;
}

/* Table Styles (unchanged but included for context) */
.customer-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.customer-table th {
    background: linear-gradient(135deg, #2e8b57, #34a853);
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
}

.customer-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #e8f5e8;
}

.customer-table tr:hover {
    background: #f8fdf9;
}

/* Responsive Design */
@media (max-width: 768px) {
    .btn-new-worker {
        padding: 8px 16px;
        font-size: 0.85rem;
    }
    
    .btn-view,
    .btn-edit,
    .btn-delete {
        padding: 5px 10px;
        font-size: 0.7rem;
        min-width: 45px;
    }
    
    td form {
        margin: 1px;
    }
    
    .customer-table th,
    .customer-table td {
        padding: 8px 10px;
        font-size: 0.85rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add loading state to delete buttons
    const deleteButtons = document.querySelectorAll('.btn-delete');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const confirmation = confirm('Are you sure you want to delete this worker? This action is irreversible.');
            if (!confirmation) {
                e.preventDefault();
                return false;
            }
            
            // Add loading state
            const originalText = button.innerHTML;
            button.innerHTML = 'Deleting...';
            button.disabled = true;
            
            // Revert after 3 seconds if still on page (form submission failed)
            setTimeout(() => {
                if (button.disabled) {
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            }, 3000);
        });
    });
});
</script>

@endsection
