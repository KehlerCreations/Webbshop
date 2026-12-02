/*let removeButtons = document.querySelectorAll(".remove-game");
for(let i=0; i<removeButtons.length; i++) {
    let button = removeButtons[i];
    
    let id = button.getAttribute("index");
    button.addEventListener("click", function() {
        fetch("remove_game.php", {
            method: "POST",
            headers: {
                "Content-Type":"application/json"
            },
            body: JSON.stringify({
                id: id
            })
        }).catch(error => console.error(error));
    });
}
    */