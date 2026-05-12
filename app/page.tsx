"use client"

import { useState, useEffect } from "react"
import Link from "next/link"

export default function FoodFusionHome() {
  const [showCookieConsent, setShowCookieConsent] = useState(true)
  const [showModal, setShowModal] = useState(false)

  useEffect(() => {
    if (typeof window !== "undefined" && localStorage.getItem("cookiesAccepted")) {
      setShowCookieConsent(false)
    }
  }, [])

  const acceptCookies = () => {
    localStorage.setItem("cookiesAccepted", "true")
    setShowCookieConsent(false)
  }

  return (
    <div className="min-h-screen bg-background text-foreground overflow-x-hidden">
      {/* Animated Background */}
      <div className="fixed inset-0 pointer-events-none z-0">
        <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_20%_20%,oklch(0.85_0.2_195_/_0.08)_0%,transparent_50%)]" />
        <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_80%_80%,oklch(0.7_0.2_30_/_0.05)_0%,transparent_50%)]" />
        <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_50%_50%,oklch(0.85_0.2_195_/_0.03)_0%,transparent_70%)]" />
      </div>

      {/* Navigation */}
      <nav className="fixed top-0 left-0 right-0 z-50 glass border-b border-border/30">
        <ul className="flex justify-center items-center gap-2 max-w-7xl mx-auto px-6 py-4 flex-wrap">
          {[
            { name: "Home", href: "/", active: true },
            { name: "About Us", href: "/about" },
            { name: "Recipes", href: "/recipes" },
            { name: "Community", href: "/community" },
            { name: "Contact", href: "/contact" },
            { name: "Login", href: "/login" },
          ].map((item) => (
            <li key={item.name}>
              <Link
                href={item.href}
                className={`relative px-5 py-2.5 text-sm font-medium uppercase tracking-wider rounded-xl transition-all duration-300
                  ${item.active ? "text-primary" : "text-muted-foreground hover:text-foreground hover:bg-white/5"}
                  group`}
              >
                {item.name}
                <span className="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-primary shadow-[0_0_10px_var(--primary)] group-hover:w-3/5 transition-all duration-300" />
              </Link>
            </li>
          ))}
          <li>
            <button
              onClick={() => setShowModal(true)}
              className="px-5 py-2.5 text-sm font-medium uppercase tracking-wider text-primary border border-primary/30 rounded-xl hover:bg-primary/10 transition-all duration-300"
            >
              Join Us
            </button>
          </li>
        </ul>
      </nav>

      {/* Hero Section */}
      <section className="relative min-h-screen flex items-center justify-center text-center px-6 pt-24 pb-20 overflow-hidden">
        {/* Grid Background */}
        <div className="absolute inset-0 opacity-30 animate-grid-move">
          <div
            className="absolute inset-0"
            style={{
              backgroundImage:
                "linear-gradient(oklch(1_0_0_/_0.1) 1px, transparent 1px), linear-gradient(90deg, oklch(1_0_0_/_0.1) 1px, transparent 1px)",
              backgroundSize: "60px 60px",
            }}
          />
        </div>

        {/* Glowing Orb */}
        <div className="absolute w-[600px] h-[600px] bg-[radial-gradient(circle,oklch(0.85_0.2_195_/_0.3)_0%,transparent_70%)] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 animate-pulse-glow pointer-events-none" />

        <div className="relative z-10 max-w-4xl">
          <h1 className="font-display text-5xl sm:text-6xl md:text-7xl lg:text-8xl font-bold leading-tight mb-6 bg-gradient-to-r from-foreground via-primary to-accent bg-clip-text text-transparent animate-text-glow">
            Welcome to FoodFusion
          </h1>
          <p className="text-lg sm:text-xl text-muted-foreground mb-10 max-w-2xl mx-auto leading-relaxed">
            Experience the future of culinary exploration. Discover, share, and create extraordinary recipes with our
            global community.
          </p>
          <Link
            href="#recipes"
            className="inline-flex items-center justify-center gap-3 px-9 py-4 text-sm font-semibold uppercase tracking-wider rounded-full bg-gradient-to-r from-primary to-[oklch(0.75_0.18_195)] text-primary-foreground shadow-[0_4px_20px_var(--glow-primary)] hover:shadow-[0_8px_30px_var(--glow-primary),0_0_50px_oklch(0.85_0.2_195_/_0.1)] hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group"
          >
            <span className="relative z-10">Explore Recipes</span>
            <span className="absolute top-0 left-[-100%] w-full h-full bg-gradient-to-r from-transparent via-white/30 to-transparent group-hover:left-[100%] transition-all duration-500" />
          </Link>
        </div>
      </section>

      <div className="relative z-10 max-w-7xl mx-auto px-6 py-20">
        {/* Events Carousel */}
        <div className="glass rounded-2xl p-10 text-center mb-16 relative overflow-hidden">
          <div className="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-primary to-transparent" />
          <h2 className="font-display text-2xl font-bold mb-4">Upcoming Events</h2>
          <p className="text-muted-foreground text-lg">
            Pasta Masterclass - April 20 | Baking 101 - April 25 | Fusion Cooking Workshop - May 2
          </p>
        </div>

        {/* News Feed */}
        <div className="bg-card border border-border/30 rounded-2xl p-12 mb-16">
          <h2 className="font-display text-3xl md:text-4xl font-bold text-center mb-4">Latest News</h2>
          <div className="w-20 h-0.5 bg-gradient-to-r from-transparent via-primary to-transparent mx-auto mb-12 shadow-[0_0_20px_var(--primary)]" />

          <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
            {[
              {
                title: "Featured: 10 Quick Vegan Recipes",
                desc: "Easy and delicious plant-based meals for busy days. Revolutionize your kitchen with these innovative recipes.",
              },
              {
                title: "Trending: Air Fryer Innovations",
                desc: "Discover the latest air fryer techniques for healthy, crispy perfection without the guilt.",
              },
            ].map((news, idx) => (
              <div
                key={idx}
                className="glass rounded-xl p-8 transition-all duration-300 hover:-translate-y-1 hover:border-primary/30 hover:shadow-[0_0_30px_var(--glow-primary)] relative overflow-hidden group"
              >
                <div className="absolute top-0 left-0 w-1 h-full bg-gradient-to-b from-primary to-accent opacity-0 group-hover:opacity-100 transition-opacity duration-300" />
                <h3 className="font-display text-xl font-semibold mb-3">{news.title}</h3>
                <p className="text-muted-foreground">{news.desc}</p>
              </div>
            ))}
          </div>
        </div>

        {/* Featured Recipes */}
        <section id="recipes" className="py-10">
          <h2 className="font-display text-3xl md:text-4xl font-bold text-center mb-4">Featured Recipes</h2>
          <div className="w-20 h-0.5 bg-gradient-to-r from-transparent via-primary to-transparent mx-auto mb-12 shadow-[0_0_20px_var(--primary)]" />

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            {[
              { emoji: "🍝", title: "Spaghetti Carbonara", desc: "Classic Italian pasta with a modern twist." },
              { emoji: "🥗", title: "Quinoa Power Bowl", desc: "Nutrient-packed superfood salad." },
              { emoji: "🍰", title: "Chocolate Lava Cake", desc: "Decadent dessert with molten center." },
            ].map((recipe, idx) => (
              <div
                key={idx}
                className="bg-card border border-border/30 rounded-2xl p-8 text-center transition-all duration-300 hover:-translate-y-2 hover:scale-[1.02] hover:border-primary hover:shadow-[0_0_30px_var(--glow-primary)] relative overflow-hidden group"
                style={{ transitionDelay: `${idx * 100}ms` }}
              >
                {/* Rotating Border Effect */}
                <div className="absolute -inset-[50%] bg-[conic-gradient(from_0deg,transparent,oklch(0.85_0.2_195_/_0.1),transparent_30%)] opacity-0 group-hover:opacity-100 group-hover:animate-border-rotate" />
                <div className="absolute inset-px bg-card rounded-[calc(1rem-1px)] z-0" />

                <div className="relative z-10">
                  <div className="text-6xl mb-5 grayscale-[20%] transition-all duration-300 group-hover:scale-110 group-hover:grayscale-0 group-hover:drop-shadow-[0_0_20px_var(--glow-primary)]">
                    {recipe.emoji}
                  </div>
                  <h3 className="font-display text-xl font-semibold mb-3">{recipe.title}</h3>
                  <p className="text-muted-foreground mb-6">{recipe.desc}</p>
                </div>
              </div>
            ))}
          </div>
        </section>
      </div>

      {/* Join Us Modal */}
      {showModal && (
        <div
          className="fixed inset-0 z-[2000] bg-black/80 backdrop-blur-sm flex items-center justify-center p-6 animate-in fade-in duration-300"
          onClick={(e) => e.target === e.currentTarget && setShowModal(false)}
        >
          <div className="bg-card border border-border/30 rounded-2xl p-12 w-full max-w-md relative animate-in slide-in-from-bottom-4 duration-300">
            <div className="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-primary to-accent" />
            <h2 className="font-display text-2xl font-bold text-center mb-8">Join FoodFusion</h2>
            <form className="flex flex-col gap-5">
              <input
                type="text"
                placeholder="First Name"
                className="bg-secondary/50 border border-border/50 rounded-xl px-5 py-4 text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:shadow-[0_0_20px_var(--glow-primary)] transition-all duration-300"
              />
              <input
                type="text"
                placeholder="Last Name"
                className="bg-secondary/50 border border-border/50 rounded-xl px-5 py-4 text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:shadow-[0_0_20px_var(--glow-primary)] transition-all duration-300"
              />
              <input
                type="email"
                placeholder="Email Address"
                className="bg-secondary/50 border border-border/50 rounded-xl px-5 py-4 text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:shadow-[0_0_20px_var(--glow-primary)] transition-all duration-300"
              />
              <input
                type="password"
                placeholder="Create Password"
                className="bg-secondary/50 border border-border/50 rounded-xl px-5 py-4 text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:shadow-[0_0_20px_var(--glow-primary)] transition-all duration-300"
              />
              <button
                type="submit"
                className="mt-3 px-6 py-4 text-sm font-semibold uppercase tracking-wider rounded-full bg-gradient-to-r from-primary to-[oklch(0.75_0.18_195)] text-primary-foreground shadow-[0_4px_20px_var(--glow-primary)] hover:shadow-[0_8px_30px_var(--glow-primary)] hover:-translate-y-0.5 transition-all duration-300"
              >
                Create Account
              </button>
            </form>
            <button
              onClick={() => setShowModal(false)}
              className="absolute top-4 right-4 w-8 h-8 flex items-center justify-center text-muted-foreground hover:text-foreground transition-colors"
            >
              &times;
            </button>
          </div>
        </div>
      )}

      {/* Cookie Consent */}
      {showCookieConsent && (
        <div className="fixed bottom-0 left-0 right-0 z-[1500] glass border-t border-border/30 px-8 py-5 flex items-center justify-center gap-5 flex-wrap">
          <span className="text-muted-foreground">We use cookies to enhance your experience.</span>
          <button
            onClick={acceptCookies}
            className="px-6 py-2.5 bg-primary text-primary-foreground rounded-xl font-semibold hover:-translate-y-0.5 hover:shadow-[0_4px_20px_var(--glow-primary)] transition-all duration-300"
          >
            Accept
          </button>
          <Link href="/privacy" className="text-primary hover:text-accent transition-colors">
            Privacy Policy
          </Link>
        </div>
      )}

      {/* Footer */}
      <footer className="relative bg-card border-t border-border/30 py-16 px-6 text-center mt-20">
        <div className="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-primary to-transparent" />
        <div className="flex justify-center gap-8 mb-8">
          {["Instagram", "Facebook", "YouTube", "Twitter"].map((social) => (
            <Link
              key={social}
              href="#"
              className="text-primary font-medium hover:text-accent hover:drop-shadow-[0_0_20px_var(--glow-primary)] transition-all duration-200"
            >
              {social}
            </Link>
          ))}
        </div>
        <p className="text-muted-foreground text-sm">
          &copy; 2024 FoodFusion. All rights reserved.{" "}
          <Link href="/privacy" className="text-primary hover:text-accent transition-colors">
            Privacy Policy
          </Link>
        </p>
      </footer>
    </div>
  )
}
