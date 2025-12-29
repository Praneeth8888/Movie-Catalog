function validateForm() {
    let name = document.getElementById("movie_name").value;
    let rating = document.getElementById("rating").value;

    if (name === "" || rating === "") {
        alert("Please fill all fields");
        return false;
    }
    return true;
}
