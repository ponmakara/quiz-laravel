<h2>Create Student</h2>

<form action="/students" method="POST">
    @csrfs

    <input type="text"
           name="name"
           placeholder="Name">

    <input type="email"
           name="email"
           placeholder="Email">

    <input type="text"
           name="phone"
           placeholder="Phone">

    <button type="submit">
        Submit
    </button>
</form>