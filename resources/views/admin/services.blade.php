<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bitmap</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Reset and Base Styles */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f1f5f9; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; color: #334155; padding: 40px 20px; }
        
        /* Card Container */
        .admin-card { background: #ffffff; width: 100%; max-width: 700px; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-top: 5px solid #2563eb; }
        
        /* Header */
        .admin-header { text-align: center; margin-bottom: 30px; }
        .admin-header h2 { color: #0f172a; font-size: 24px; font-weight: 700; margin-bottom: 8px; }
        .admin-header p { color: #475b76; font-size: 14px; }

        /* Form Groups */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; color: #1e293b; }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; background: #f8fafc; }
        .form-control:focus { outline: none; border-color: #3b82f6; background: #ffffff; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        textarea.form-control { resize: vertical; min-height: 100px; }

        /* Buttons */
        .btn-submit { width: 100%; background: #2563eb; color: white; padding: 14px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.3s ease; margin-top: 10px; }
        .btn-submit:hover { background: #1d4ed8; }
        .btn-back { display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 14px; transition: color 0.3s ease; }
        .btn-back:hover { color: #2563eb; }

        /* Success Alert */
        .alert-success { background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; border: 1px solid #bbf7d0; text-align: center; }

        /* Table Styles */
        .services-list-title { margin-top: 40px; margin-bottom: 15px; color: #0f172a; font-size: 18px; border-top: 1px solid #e2e8f0; padding-top: 20px; }
        .services-table { width: 100%; border-collapse: collapse; }
        .services-table th { text-align: left; padding: 12px; background: #f8fafc; color: #0f172a; font-size: 14px; border-bottom: 2px solid #e2e8f0; }
        .services-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; vertical-align: middle; }
        
        /* Action Buttons */
        .btn-edit { background: #e0f2fe; color: #0284c7; padding: 6px 12px; border: none; border-radius: 5px; font-weight: 600; cursor: pointer; font-size: 12px; text-decoration: none; margin-right: 5px; display: inline-block; }
        .btn-edit:hover { background: #bae6fd; }
        
        .btn-delete { background: #fee2e2; color: #dc2626; padding: 6px 12px; border: none; border-radius: 5px; font-weight: 600; cursor: pointer; font-size: 12px; }
        .btn-delete:hover { background: #fecaca; }

        /* Inline Edit Form */
        .edit-form-row { display: none; background: #f8fafc; }
        .edit-form-row.active { display: table-row; }
        .edit-form-content { padding: 20px; border: 1px solid #cbd5e1; border-radius: 8px; margin: 10px 0; }
    </style>
</head>
<body>

    <div class="admin-card">
        <div class="admin-header">
            <h2>Manage Services</h2>
            <p>Add, edit, or delete services here. Changes appear instantly on the live site.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- ADD SERVICE FORM (Your Original Code) -->
        <form action="/admin/services" method="POST">
            @csrf
            <div class="form-group">
                <label for="title">Service Title</label>
                <input type="text" id="title" name="title" class="form-control" required placeholder="e.g. Mobile App Development">
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" required placeholder="Describe what this service offers..."></textarea>
            </div>
            <input type="hidden" name="icon" value="fa-cog">
            <button type="submit" class="btn-submit">Add Service</button>
            <a href="/bitmap" class="btn-back">← Back to Live Website</a>
        </form>

        <!-- LIST OF EXISTING SERVICES WITH EDIT/DELETE -->
        <h3 class="services-list-title">Existing Services</h3>
        <table class="services-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                <!-- Normal Row -->
                <tr id="row-{{ $service->id }}">
                    <td>
                        <strong>{{ $service->title }}</strong><br>
                        <span style="font-size: 12px; color: #64748b;">{{ Str::limit($service->description, 50) }}</span>
                    </td>
                    <td style="white-space: nowrap;">
                        <!-- Edit Button -->
                        <button type="button" class="btn-edit" onclick="toggleEdit({{ $service->id }})">Edit</button>
                        
                        <!-- Delete Button -->
                        <form action="/admin/services/{{ $service->id }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this service?')">Delete</button>
                        </form>
                    </td>
                </tr>
                
                <!-- Hidden Edit Row -->
                <tr class="edit-form-row" id="edit-row-{{ $service->id }}">
                    <td colspan="2">
                        <div class="edit-form-content">
                            <form action="/admin/services/{{ $service->id }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label>Edit Title</label>
                                    <input type="text" name="title" class="form-control" value="{{ $service->title }}" required>
                                </div>
                                <div class="form-group">
                                    <label>Edit Description</label>
                                    <textarea name="description" class="form-control" rows="3" required>{{ $service->description }}</textarea>
                                </div>
                                <button type="submit" class="btn-submit" style="padding: 10px; font-size: 14px;">Save Changes</button>
                                <button type="button" class="btn-back" style="margin-top: 10px; display: inline-block;" onclick="toggleEdit({{ $service->id }})">Cancel</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    
    <script>
        function toggleEdit(id) {
            var editRow = document.getElementById('edit-row-' + id);
            var normalRow = document.getElementById('row-' + id);
            
            if (editRow.classList.contains('active')) {
                editRow.classList.remove('active');
                normalRow.style.display = 'table-row';
            } else {
                
                document.querySelectorAll('.edit-form-row.active').forEach(function(row) {
                    row.classList.remove('active');
                    var id = row.id.replace('edit-row-', '');
                    document.getElementById('row-' + id).style.display = 'table-row';
                });
                
                editRow.classList.add('active');
                normalRow.style.display = 'none';
            }
        }
    </script>

</body>
</html>