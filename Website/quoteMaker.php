<script>
const quotes = [
    "“Rise, Tarnished.” – Elden Ring",
    "“The beat is your weapon.” – Beat Saber",
    "“I’d like to give you a bouquet of crops.” – Stardew Valley",
    "“We are in the future!” – Half-Life: Alyx",
    "“Everything is made of blocks.” – Minecraft",
    "“Courage need not be remembered, for it is never forgotten.” – Zelda: BOTW",
    "“You’re all that’s left now. You’re our only hope.” – Resident Evil Village",
    "“Driving is the best way to escape reality.” – Gran Turismo 7",
    "“Yahoo!” – Super Mario Odyssey",
    "“The universe is yours to explore.” – No Man’s Sky",
    "“We can do this together.” – Hades",
    "“You can do the impossible.” – Celeste",
    "“Seek the light in the dark.” – Hollow Knight",
    "“The cycle ends here.” – God of War Ragnarök",
    "“Let’s enjoy this island life!” – Animal Crossing",
    "“With great power comes great responsibility.” – Spider-Man 2",
    "“You’re a good man, Arthur.” – Red Dead Redemption 2",
    "“Wind’s howling.” – The Witcher 3",
    "“FIGHT!” – Super Smash Bros. Ultimate",
    "“Emergency meeting!” – Among Us",
    "“Stay sharp.” – Valorant",
    "“Victory Royale!” – Fortnite",
    "“You are the Apex Champion.” – Apex Legends",
    "“Pentakill!” – League of Legends",
    "“Heroes never die!” – Overwatch 2",
    "“What a save!” – Rocket League",
    "“Dig. Fight. Build.” – Terraria",
    "“Do not deal with the devil.” – Cuphead",
    "“Raise anchor!” – Sea of Thieves",
    "“Is anyone here?” – Phasmophobia",
    "“Fus Ro Dah!” – Skyrim",
    "“War never changes.” – Fallout 4",
    "“Rip and tear… until it is done.” – Doom Eternal",
    "“Stay frosty.” – Modern Warfare II",
    "“Where am I…?” – Resident Evil 4 VR",
    "“Every adventure begins with a step.” – Moss",
    "“Back to work!” – Job Simulator",
    "“Move to the rhythm.” – Pistol Whip",
    "“Explore infinitely.” – No Man’s Sky VR",
    "“May the Force be with you.” – Star Wars: Squadrons"
];

function setInitialQuote() {
    const quoteBox = document.getElementById("quote-box");
    const randomIndex = Math.floor(Math.random() * quotes.length);
    quoteBox.textContent = quotes[randomIndex];
    quoteBox.style.opacity = 1;
}

function changeQuoteWithFade() {
    const quoteBox = document.getElementById("quote-box");

    // Fade out
    quoteBox.style.opacity = 0;

    setTimeout(() => {
        // After fade-out, change the quote
        const randomIndex = Math.floor(Math.random() * quotes.length);
        quoteBox.textContent = quotes[randomIndex];

        // Fade back in
        quoteBox.style.opacity = 1;
    }, 1500);
}

window.addEventListener("load", () => {
    setInitialQuote();
    setInterval(changeQuoteWithFade, 5000);
});
</script>
