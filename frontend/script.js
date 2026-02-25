document.addEventListener('DOMContentLoaded', () => {
    const members = [
        { name: "Benard Makodingo", score: 350, image: "https://i.pravatar.cc/150?img=3", colorClass: "bg-rose" },
        { name: "kigSmall Foot", score: 225, image: "https://i.pravatar.cc/150?img=60", colorClass: "bg-green" },
        { name: "Caroline Likhoi", score: 117, image: "https://i.pravatar.cc/150?img=5", colorClass: "bg-beige" },
        { name: "Caroline Likhoi", score: 321, image: "https://i.pravatar.cc/150?img=5", colorClass: "bg-pink" }
    ];

    const gridContainer = document.getElementById('statsGrid');

    members.forEach(member => {
        const card = document.createElement('div');
        card.className = `col-12 col-md-6 stat-card ${member.colorClass}`;

        card.innerHTML = `
            <div class="stat-header d-flex align-items-center gap-2 mb-2">
                <img src="${member.image}" alt="${member.name}" class="mini-avatar">
                <span class="user-name">${member.name}</span>
            </div>
            <div class="stat-number">${member.score}</div>
        `;

        gridContainer.appendChild(card);
    });

    // Membership toggle
    const membershipHeaders = document.querySelectorAll('.mem-header');
    membershipHeaders.forEach(header => {
        header.addEventListener('click', () => {
            const body = header.nextElementSibling;
            body.classList.toggle('show');
        });
    });
});