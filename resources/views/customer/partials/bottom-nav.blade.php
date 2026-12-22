<style>
    .bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #1B2432;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        justify-content: space-around;
        align-items: center;
        padding: 14px 8px calc(14px + env(safe-area-inset-bottom));
        z-index: 900;
    }
    .bottom-nav a {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        color: #64748B;
        font-size: 12px;
        font-weight: 600;
        flex: 1;
    }
    .bottom-nav a i {
        font-size: 24px;
    }
    .bottom-nav a.active {
        color: #249EF0;
    }
    @media (min-width: 768px) {
        .bottom-nav {
            max-width: 560px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 20px 20px 0 0;
        }
    }
</style>
<nav class="bottom-nav">
    <a href="{{ url('/app/search') }}" class="{{ ($activeNav ?? '') === 'feed' ? 'active' : '' }}">
        <i class="fa-solid fa-hand-pointer"></i>
        <span>SHNOUP</span>
    </a>
    <a href="{{ url('/app/wishlist') }}" class="{{ ($activeNav ?? '') === 'wishlist' ? 'active' : '' }}">
        <i class="fa-solid fa-heart"></i>
        <span>Wishlist</span>
    </a>
    <a href="{{ url('/app/basket') }}" class="{{ ($activeNav ?? '') === 'basket' ? 'active' : '' }}">
        <i class="fa-solid fa-cart-shopping"></i>
        <span>Basket</span>
    </a>
    <a href="{{ url('/app/discover') }}" class="{{ ($activeNav ?? '') === 'discover' ? 'active' : '' }}">
        <i class="fa-solid fa-magnifying-glass"></i>
        <span>Discover</span>
    </a>
    <a href="{{ url('/app/profile') }}" class="{{ ($activeNav ?? '') === 'you' ? 'active' : '' }}">
        <i class="fa-solid fa-user"></i>
        <span>You</span>
    </a>
</nav>
