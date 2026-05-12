"use client"

import { useState } from "react"
import Link from "next/link"

const recipes = [
  { emoji: "🍝", title: "Spaghetti Carbonara", category: "Italian", time: "30 min", difficulty: "Medium", rating: 4.8 },
  { emoji: "🥗", title: "Quinoa Power Bowl", category: "Healthy", time: "20 min", difficulty: "Easy", rating: 4.9 },
  { emoji: "🍰", title: "Chocolate Lava Cake", category: "Dessert", time: "45 min", difficulty: "Hard", rating: 4.7 },
  { emoji: "🍜", title: "Ramen Tonkotsu", category: "Japanese", time: "2 hrs", difficulty: "Hard", rating: 4.9 },
  { emoji: "🌮", title: "Street Tacos", category: "Mexican", time: "25 min", difficulty: "Easy", rating: 4.6 },
  { emoji: "🍛", title: "Butter Chicken", category: "Indian", time: "50 min", difficulty: "Medium", rating: 4.8 },
  { emoji: "🥘", title: "Paella Valenciana", category: "Spanish", time: "1 hr", difficulty: "Medium", rating: 4.7 },
  { emoji: "🍣", title: "Dragon Roll", category: "Japanese", time: "40 min", difficulty: "Hard", rating: 4.5 },
  { emoji: "🥧", title: "Apple Pie Classic", category: "Dessert", time: "1.5 hrs", difficulty: "Medium", rating: 4.8 },
]

const categories = ["All", "Italian", "Healthy", "Dessert", "Japanese", "Mexican", "Indian", "Spanish"]

export default function RecipesPage() {
  const [activeCategory, setActiveCategory] = useState("All")
  const [searchQuery, setSearchQuery] = useState("")

  const filteredRecipes = recipes.filter((recipe) => {
    const matchesCategory = activeCategory === "All" || recipe.category === activeCategory
    const matchesSearch = recipe.title.toLowerCase().includes(searchQuery.toLowerCase())
    return matchesCategory && matchesSearch
  })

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
            { name: "Home", href: "/" },
            { name: "About Us", href: "/about" },
            { name: "Recipes", href: "/recipes", active: true },
            { name: "Community", href: "/community" },
            { name: "Contact", href: "/contact" },
            { name: "Login", href: "/login" },
          ].map((item) => (
            <li key={item.name}>
              <Link href={item.href} className={`relative px-5 py-2.5 text-sm font-medium uppercase tracking-wider rounded-xl transition-all duration-300 ${item.active ? "text-primary" : "text-muted-foreground hover:text-foreground hover:bg-white/5"} group`}>
                {item.name}
                <span className="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-primary shadow-[0_0_10px_var(--primary)] group-hover:w-3/5 transition-all duration-300" />
              </Link>
            </li>
          ))}
        </ul>
      </nav>

      {/* Hero Section */}
      <section className="relative min-h-[50vh] flex items-center justify-center text-center px-6 pt-24 pb-16 overflow-hidden">
        <div className="absolute inset-0 opacity-30 animate-grid-move">
          <div className="absolute inset-0" style={{ backgroundImage: "linear-gradient(oklch(1_0_0_/_0.1) 1px, transparent 1px), linear-gradient(90deg, oklch(1_0_0_/_0.1) 1px, transparent 1px)", backgroundSize: "60px 60px" }} />
        </div>
        <div className="absolute w-[500px] h-[500px] bg-[radial-gradient(circle,oklch(0.85_0.2_195_/_0.25)_0%,transparent_70%)] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 animate-pulse-glow pointer-events-none" />

        <div className="relative z-10 max-w-4xl">
          <h1 className="font-display text-5xl sm:text-6xl md:text-7xl font-bold leading-tight mb-6 bg-gradient-to-r from-foreground via-primary to-accent bg-clip-text text-transparent animate-text-glow">
            Recipe Collection
          </h1>
          <p className="text-lg sm:text-xl text-muted-foreground max-w-2xl mx-auto leading-relaxed">
            Explore thousands of curated recipes from around the world. Find your next culinary adventure.
          </p>
        </div>
      </section>

      <div className="relative z-10 max-w-7xl mx-auto px-6 py-10">
        {/* Search & Filter */}
        <div className="glass rounded-2xl p-8 mb-12">
          <div className="flex flex-col md:flex-row gap-6 items-center justify-between">
            <div className="relative w-full md:w-96">
              <input type="text" placeholder="Search recipes..." value={searchQuery} onChange={(e) => setSearchQuery(e.target.value)} className="w-full bg-secondary/50 border border-border/50 rounded-xl px-5 py-4 pl-12 text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:shadow-[0_0_20px_var(--glow-primary)] transition-all duration-300" />
              <svg className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
            <div className="flex flex-wrap gap-2 justify-center">
              {categories.map((category) => (
                <button key={category} onClick={() => setActiveCategory(category)} className={`px-4 py-2 text-sm font-medium rounded-xl transition-all duration-300 ${activeCategory === category ? "bg-primary text-primary-foreground shadow-[0_0_20px_var(--glow-primary)]" : "text-muted-foreground hover:text-foreground hover:bg-white/5 border border-border/30"}`}>
                  {category}
                </button>
              ))}
            </div>
          </div>
        </div>

        {/* Recipe Grid */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
          {filteredRecipes.map((recipe, idx) => (
            <div key={idx} className="bg-card border border-border/30 rounded-2xl p-8 transition-all duration-300 hover:-translate-y-2 hover:scale-[1.02] hover:border-primary hover:shadow-[0_0_30px_var(--glow-primary)] relative overflow-hidden group">
              <div className="absolute -inset-[50%] bg-[conic-gradient(from_0deg,transparent,oklch(0.85_0.2_195_/_0.1),transparent_30%)] opacity-0 group-hover:opacity-100 group-hover:animate-border-rotate" />
              <div className="absolute inset-px bg-card rounded-[calc(1rem-1px)] z-0" />

              <div className="relative z-10">
                <div className="text-6xl mb-5 grayscale-[20%] transition-all duration-300 group-hover:scale-110 group-hover:grayscale-0 group-hover:drop-shadow-[0_0_20px_var(--glow-primary)] text-center">
                  {recipe.emoji}
                </div>
                <div className="flex items-center justify-between mb-3">
                  <span className="text-xs font-medium text-primary bg-primary/10 px-3 py-1 rounded-full">{recipe.category}</span>
                  <div className="flex items-center gap-1 text-accent">
                    <span>&#9733;</span>
                    <span className="text-sm font-medium">{recipe.rating}</span>
                  </div>
                </div>
                <h3 className="font-display text-xl font-semibold mb-3">{recipe.title}</h3>
                <div className="flex items-center gap-4 text-sm text-muted-foreground">
                  <span className="flex items-center gap-1">
                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {recipe.time}
                  </span>
                  <span className={`px-2 py-0.5 rounded text-xs ${recipe.difficulty === "Easy" ? "bg-green-500/20 text-green-400" : recipe.difficulty === "Medium" ? "bg-yellow-500/20 text-yellow-400" : "bg-red-500/20 text-red-400"}`}>
                    {recipe.difficulty}
                  </span>
                </div>
              </div>
            </div>
          ))}
        </div>

        {filteredRecipes.length === 0 && (
          <div className="text-center py-20">
            <p className="text-muted-foreground text-lg">No recipes found. Try a different search or category.</p>
          </div>
        )}

        {/* CTA Section */}
        <div className="glass rounded-2xl p-12 text-center relative overflow-hidden">
          <div className="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-primary to-transparent" />
          <div className="absolute w-[300px] h-[300px] bg-[radial-gradient(circle,oklch(0.7_0.2_30_/_0.15)_0%,transparent_70%)] top-1/2 right-0 -translate-y-1/2 translate-x-1/2 animate-pulse-glow pointer-events-none" />
          <h2 className="font-display text-3xl font-bold mb-4 relative z-10">Have a Recipe to Share?</h2>
          <p className="text-muted-foreground mb-8 max-w-lg mx-auto relative z-10">Join our community and share your culinary creations with food lovers worldwide.</p>
          <Link href="/community" className="inline-flex items-center justify-center gap-3 px-9 py-4 text-sm font-semibold uppercase tracking-wider rounded-full bg-gradient-to-r from-primary to-[oklch(0.75_0.18_195)] text-primary-foreground shadow-[0_4px_20px_var(--glow-primary)] hover:shadow-[0_8px_30px_var(--glow-primary)] hover:-translate-y-1 transition-all duration-300 relative z-10">
            Submit Your Recipe
          </Link>
        </div>
      </div>

      {/* Footer */}
      <footer className="relative bg-card border-t border-border/30 py-16 px-6 text-center mt-20">
        <div className="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-primary to-transparent" />
        <div className="flex justify-center gap-8 mb-8">
          {["Instagram", "Facebook", "YouTube", "Twitter"].map((social) => (
            <Link key={social} href="#" className="text-primary font-medium hover:text-accent hover:drop-shadow-[0_0_20px_var(--glow-primary)] transition-all duration-200">
              {social}
            </Link>
          ))}
        </div>
        <p className="text-muted-foreground text-sm">&copy; 2024 FoodFusion. All rights reserved.</p>
      </footer>
    </div>
  )
}
