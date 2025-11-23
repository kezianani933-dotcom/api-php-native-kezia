<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>API Contract</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f4f5f7ff;
    padding: 20px;
  }
  h1 {
    text-align: center;
    color: #333;
  }
  table {
    border-collapse: collapse;
    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
    font-size: 12px;
  }
  th, td {
    border: 1px solid #14c1d8ff;
    padding: 8px;
    text-align: left;
  }
  th {
    background-color: #00b4d8;
    color: #fff;
  }
  tr:nth-child(even) {
    background-color: #8cd6d2;
  }
  tr:nth-child(odd) {
    background-color: #5eb7b2;
  }
</style>
</head>
<body>
  <h1>API Contract</h1>
  <table>
    <thead>
      <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Auth</th>
        <th>Body Params</th>
        <th>Response</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>/api/v1/health</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{ "id": "...", "name": "...", "email": "...", "password_hash": "...", "role": "..." }</td>
      </tr>
      <tr>
        <td>/api/v1/contract</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>-</td>
        <td>{ "id": "...", "name": "...", "email": "...", "password_hash": "...", "role": "..." }</td>
      </tr>
      <tr>
        <td>/api/v1/version</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{ "success": true, "data": { ... } }</td>
      </tr>
      <tr>
        <td>/api/v1/auth/login</td>
        <td>POST</td>
        <td>-</td>
        <td>name, email, password_hash, role</td>
        <td>{ "success": true, "data": { ... } }</td>
      </tr>
      <tr>
        <td>/api/v1/users</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>-</td>
        <td>{ "id": "...", "name": "...", "email": "...", "password_hash": "...", "role": "..." }</td>
      </tr>
      <tr>
        <td>/api/v1/users/{id}</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>-</td>
        <td>{ "id": "...", "name": "...", "email": "...", "password_hash": "...", "role": "..." }</td>
      </tr>
      <tr>
        <td>/api/v1/users</td>
        <td>POST</td>
        <td>Bearer</td>
        <td>name, email, password_hash, role</td>
        <td>{ "success": true, "data": { ... } }</td>
      </tr>
      <tr>
        <td>/api/v1/users/{id}</td>
        <td>PUT</td>
        <td>Bearer</td>
        <td>name, email, password_hash, role</td>
        <td>{ "success": true, "data": { ... } }</td>
      </tr>
      <tr>
        <td>/api/v1/users/{id}</td>
        <td>DELETE</td>
        <td>Bearer</td>
        <td>-</td>
        <td>{ "success": true, "message": "Deleted" }</td>
      </tr>
      <tr>
        <td>/api/v1/upload</td>
        <td>POST</td>
        <td>Bearer</td>
        <td>name, email, password_hash, role</td>
        <td>{ "success": true, "data": { ... } }</td>
      </tr>
    </tbody>
  </table>
</body>
</html>
