<div style="margin-left:auto;margin-right:auto;">
<style media="all">
    @page {
		margin: 0;
		padding:0;
	}
	*{
		margin: 0;
		padding: 0;
	}
	body{
		line-height: 1.5;
		font-family: 'DejaVuSans', 'sans-serif';
		color: #333542;
	}
	div{
		font-size: 1rem;
	}
	.gry-color *,
	.gry-color{
		color:#878f9c;
	}
	table{
		width: 100%;
	}
	table th{
		font-weight: normal;
	}
	table.padding th{
		padding: .5rem .7rem;
	}
	table.padding td{
		padding: .7rem;
	}
	table.sm-padding td{
		padding: .2rem .7rem;
	}
	.border-bottom td,
	.border-bottom th{
		border-bottom:1px solid #eceff4;
	}
	.text-left{
		text-align:left;
	}
	.text-right{
		text-align:right;
	}
    .text-center{
		text-align:center;
	}
	.small{
		font-size: .85rem;
	}
	.strong{
		font-weight: bold;
	}
</style>

	@php
		$logo = App\Models\User::where('id',1)->first();
	@endphp

	<div style="background: #eceff4;padding: 1.5rem;">
		<table>
			<tr>
				<td>
					<img src="data:image/png;base64,{{ base64_encode(file_get_contents(url('frontend/images/webimages/logo.png'))) }}" height="40" style="display:inline-block;">
				</td>
			</tr>
		</table>

	</div>

	<div style="border-bottom:1px solid #eceff4;margin: 0 1.5rem;"></div>

    <div style="padding: 1.5rem;">
        Total Premium Members : {{ $count }}
		<table class="padding text-center small border-bottom">
			<thead>
                <tr class="gry-color" style="background: #eceff4;">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Current Package (Name)</th>
                    <th>Current Package (Price)</th>
                </tr>
			</thead>
			<tbody class="strong">
                @foreach ($premium_members as $key => $value)
	                <tr>
                        <td>{{ $value->user_unique_id }}</td>
						<td>{{ $value->name }}</td>
						<td>{{ $value->gender == 1 ? 'male' : 'female' }}</td>
						<td>{{ $value->email }}</td>
						<td>{{ $value->phone }}</td>
						<td>{{ $value->package_name }}</td>
						<td>{{ $value->package_price }}</td>
					</tr>
				@endforeach
            </tbody>
		</table>
	</div>

</div>
