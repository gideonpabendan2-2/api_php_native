<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Contract</title>
    <style>
       body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, #e3eeff, #f7faff);
    margin: 40px;
}

/* Judul */
h1 {
    text-align: center;
    color: #0a2b8a;
    margin-bottom: 35px;
    font-size: 32px;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.15);
}

/* Table Container */
table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255, 255, 255, 0.7);
    border-radius: 14px;
    overflow: hidden;
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    animation: fadeIn 0.6s ease-in-out;
}

/* Header */
th {
    background: linear-gradient(135deg, #0016a3, #0033cc);
    color: white;
    padding: 14px;
    font-size: 16px;
    font-weight: bold;
}

/* Rows */
td {
    padding: 14px;
    border-bottom: 1px solid #ddd;
    transition: background 0.3s ease;
}

th, td {
    text-align: center;
}

/* Row Hover Effect */
tr:hover td {
    background-color: #e8f1ff;
}

/* Zebra Effect */
tr:nth-child(even) td {
    background-color: rgba(240, 248, 255, 0.6);
}

/* Code block styling */
code {
    background-color: #eef3ff;
    color: #00339e;
    padding: 4px 7px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    border: 1px solid #d6e2ff;
}

/* Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>
<h1>API Contract</h1> 

<table> 
    <tr> 
        <th>Endpoint</th> 
        <th>Method</th> 
        <th>Autentikasi</th> 
        <th>Params/Body</th> 
        <th>Respon</th> 
    </tr>

    <!-- 1. HEALTH -->
    <tr>
        <td>/api/v1/health</td> 
        <td>GET</td>
        <td>Tidak</td> 
        <td>-</td>
        <td>{ "status": "OK" }</td>
    </tr>

    <!-- 2. CONTRACT -->
    <tr>
        <td>/api/v1/contract</td> 
        <td>GET</td>
        <td>Tidak</td> 
        <td>-</td>
        <td>Informasi layanan API {...}</td>
    </tr>

    <!-- 3. LOGIN -->
    <tr>
        <td>/api/v1/auth/login</td>
        <td>POST</td>
        <td>Tidak</td>
        <td>email, password</td>
        <td>Token {...}</td>
    </tr>

    <!-- 4. USERS ADMIN -->
    <tr>
        <td>/api/v1/users/admin</td> 
        <td>GET</td>
        <td>Bearer</td>
        <td>-</td>
        <td>Daftar User Berrole Admin {...}</td>
    </tr>

    <!-- 5. USERS LIST -->
    <tr>
        <td>/api/v1/users</td> 
        <td>GET</td>
        <td>Bearer</td> 
        <td>page, per_page</td>
        <td>Meta {...} Data {...}</td>
    </tr>

    <!-- 6. SHOW USER -->
    <tr>
        <td>/api/v1/users/{id}</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>-</td>
        <td>User Data {...}</td>
    </tr>

    <!-- 7. CREATE USER -->
    <tr>
        <td>/api/v1/users</td>
        <td>POST</td>
        <td>Bearer</td>
        <td>name, email, password</td>
        <td>User Data Baru {...}</td>
    </tr>

    <!-- 8. UPDATE USER -->
    <tr>
        <td>/api/v1/users/{id}</td>
        <td>PUT</td>
        <td>Bearer</td>
        <td>name, email</td>
        <td>User Data Diperbarui {...}</td>
    </tr>

    <!-- 9. DELETE USER -->
    <tr>
        <td>/api/v1/users/{id}</td>
        <td>DELETE</td>
        <td>Bearer</td>
        <td>-</td>
        <td>{ "message": "User berhasil dihapus" }</td>
    </tr>

    <!-- 10. VERSION -->
    <tr>
        <td>/api/v1/version</td> 
        <td>GET</td>
        <td>Tidak</td> 
        <td>-</td>
        <td>{ "version": "1.0.0" }</td>
   </tr>

</table>

</html>
