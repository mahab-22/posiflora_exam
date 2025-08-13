<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<table id="table" style="border: 1px solid">
</table>
<script>
    setInterval(() => {
        fetch('/api/viewNotifications')
            .then(response => {
                return response.json();
            })
            .then(data => {
                console.log(data);
                const table = document.querySelector('#table');
                table.innerHTML = '';
                let notes = '<thead><tr><td>Email</td><td>Message</td></tr></thead>';
                data.forEach((item, index) => {
                    notes +=`<tr><td>${item.email}</td><td>${item.message}</td></tr>`;
                });
                console.log(notes);
                table.innerHTML = notes;
            });
    }, 3000);
</script>
</body>
</html>
