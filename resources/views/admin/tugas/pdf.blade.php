<table width="100%" align="center">
    <thead>
    <tr>
      <th colspan="7" align="center">Data Tugas</th>
    </tr>
    <tr>
      <th colspan="7" align="center">
        Tanggal : {{ $tanggal }}
      </th>
    </tr>
      <tr>
      <th colspan="7" align="center">
        Pukul : {{ $jam }}
      </th>
      </tr>
      <tr>
      <th width="5"  align="center">No</th>
      <th width="20" align="center">Nama</th>
      <th width="20" align="center">Email</th>
      <th width="20" align="center">Jabatan</th>
      <th width="20" align="center">Tugas</th>
      <th width="20" align="center">Tanggal Mulai</th>
      <th width="20" align="center">Tanggal Selesai</th>
      </tr>
    </thead>
    <tbody>
        @foreach ($tugas as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->user->nama }}</td>
            <td>{{ $item->user->email }}</td>
            <td>{{ $item->user->jabatan }}</td>
            <td>{{ $item->tugas }}</td>
            <td>{{ $item->tanggal_mulai }}</td>
            <td>{{ $item->tanggal_selesai }}</td>

        </tr>
        @endforeach
    </tbody>
</table>
