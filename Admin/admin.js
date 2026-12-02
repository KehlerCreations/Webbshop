let removeButtons = document.querySelectorAll(".remove-game");
for(let i=0; i<removeButtons.length; i++) {
    let button = removeButtons[i];
    
    let gameId = button.index;
    button.addEventListener("click", function() {
        fetch("remove_game.php", {
            method: "POST",
            headers: {
                "Content-Type":"application/json"
            },
            body: JSON.stringify({
                game_id: gameId
            })
        }).then(response => response.json())
        .then(data => {})
        .catch(error => console.error(error));
    });
}