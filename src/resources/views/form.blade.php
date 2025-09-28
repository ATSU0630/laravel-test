<!DOCTYPE html>
<html>
<head>
    <title>掛け算フォーム</title>
</head>
<body>
    <h1>掛け算フォーム</h1>
    <form action="/calculate" method="POST">
        @csrf
        <input type="number" name="num1" placeholder="数値1" required>
        <input type="number" name="num2" placeholder="数値2" required>
        <button type="submit">送信</button>
    </form>
    <table>
        @foreach($histories as $history)
        <tr>
            <td>{{ $history->num1 }}</td>
            <td>{{ $history->num2 }}</td>
            <td>{{ $history->result }}</td>
        </tr>
        @endforeach
    </table>

    {{ $histories->links() }}


</body>
</html>
