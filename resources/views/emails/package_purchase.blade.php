<!DOCTYPE html>
<html>
<head>
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
.p_code{
float:right;
margin-top:-70px;
}
.t_cen
{
text-align: right;
}
</style>
</head>
<body>

<h2>Invoice</h2> 
<span class="p_code"><h2>Purchase Code : {{ $payment_code }}</h2> </span>
<hr><br>

<br>
<p><b>Billed To,</b></p>
<p><b>Name </b>{{ $name }}</p>
<p><b>Email</b> {{ $email }}</p>
<p><b>Phone</b> {{ $phone }}</p>
<br>
<p><b>Payment Method :</b> {{ $payment_method }}</p>
<p><b>Payment Status </b> {{ $payment_status }}</p>
    

<br>
<h2>Purchase summary</h2>
<table>
  <tr>
    <th>Item</th>
    <th>Price</th>
  </tr>
  <tr>
    <td>Package Name: {{ $package_name }}</td>
    <td>Rs {{ $amount }} </td>
  </tr>
  <tr>
    <td class="t_cen"><b>Total</b></td>
    <td> Rs {{ $amount }}</td>
  </tr>


</table>

</body>
</html>