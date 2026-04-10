<div>
    <h1>Add new user</h1>
    <form action="adduser" method="post">
        @csrf
        <div class="form-wrapper">
            <input type="text" placeholder="Enter your name" name="username">
        </div >
        <div class="form-wrapper">
            <input type="text" placeholder="Enter your email" name="email">
        </div>
        <div class="form-wrapper">
            <input type="text" placeholder="Enter your city" name="city">
        </div>
        <div  class="form-wrapper">
            <button>Add new user</button>
        </div>
        
    </form>
</div>
<style>
    input {
    border: orange 2px solid;
    height: 35px;
    width: 200px;
    border-radius: 2px;
    color: orange;
}
.form-wrapper{
    margin:10px;
}
button{
     border: orange 2px solid;
    height: 35px;
    width: 200px;
    border-radius: 2px;
    color: orange;
    background-color: white;
    cursor:pointer;

}
</style>