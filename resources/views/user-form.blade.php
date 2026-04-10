<div>
    <h1>Add new user</h1>
    <form action="adduser" method="post">
        @csrf
        <h3>User skill</h3>
        <div>
            <input type="checkbox" name="skill[]" value="PHP" id="php">
            <label for="php">PHP</label>
            <input type="checkbox" name="skill[]" value="Node" id="node">
            <label for="node">Node</label>
            <input type="checkbox" name="skill[]" value="Java" id="java">
            <label for="java">Java</label>
        </div>
        <h3>Gender</h3>
        <div>
            <input type="radio" name="gender1" value="male" id="male">
            <label for="male">Male</label>
            <input type="radio" name="gender2" value="female" id="female">
            <label for="female">Female</label>
            
        </div>
        <h3>City</h3>
        <div>
            <select name="city" id="">
                <option value="Dhaka">Dhaka</option>
                <option value="Kolkata">Kolkata</option>
                <option value="Munich">Munich</option>
            </select>
        </div>
        <br>
        <button>Add new user </button>


    </form>
</div>
