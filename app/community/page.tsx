"use client"

import { useState } from "react"
import Link from "next/link"

const posts = [
  { author: "Chef Maria", avatar: "CM", content: "Just perfected my grandmother's secret paella recipe!", likes: 234, comments: 45, time: "2h ago" },
  { author: "HomeChef_Alex", avatar: "HA", content: "Who else is obsessed with air fryer recipes? Share your favorites!", likes: 189, comments: 67, time: "4h ago" },
  { author: "BakingQueen", avatar: "BQ", content: "My sourdough journey day 30 - finally got that perfect crust!", likes: 456, comments: 89, time: "6h ago" },
  { author: "VeganVibes", avatar: "VV", content: "This tofu scramble changed my breakfast game forever!", likes: 312, comments: 52, time: "8h ago" },
]

const topChefs = [
  { name: "Gordon R.", points: 12450, rank: 1 },
  { name: "Julia M.", points: 11890, rank: 2 },
  { name: "Marco P.", points: 10234, rank: 3 },
  { name: "Nigella L.", points: 9876, rank: 4 },
  { name: "Jamie O.", points: 9543, rank: 5 },
]

const challenges = [
  { title: "30-Minute Meals", participants: 1234, prize: "$500", deadline: "3 days left" },
  { title: "Zero Waste Cooking", participants: 876, prize: "$300", deadline: "1 week left" },
  { title: "Global Fusion", participants: 2100, prize: "$1000", deadline: "2 weeks left" },
]

export default function CommunityPage() {
  const [activeTab, setActiveTab] = useState("trending")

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
            { name: "Recipes", href: "/recipes" },
            { name: "Community", href: "/community", active: true },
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
            Community Cookbook
          </h1>
          <p className="text-lg sm:text-xl text-muted-foreground max-w-2xl mx-auto leading-relaxed">
            Connect with food lovers, share your creations, and compete in exciting cooking challenges.
          </p>
        </div>
      </section>

      <div className="relative z-10 max-w-7xl mx-auto px-6 py-10">
        {/* Stats Bar */}
        <div className="glass rounded-2xl p-8 mb-12">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            {[
              { value: "25.6K", label: "Active Members" },
              { value: "8.2K", label: "Recipes Shared" },
              { value: "156", label: "Live Now" },
              { value: "42", label: "Challenges" },
            ].map((stat, idx) => (
              <div key={idx} className="transition-all duration-300 hover:scale-105">
                <div className="font-display text-3xl font-bold text-primary mb-1">{stat.value}</div>
                <div className="text-muted-foreground text-sm">{stat.label}</div>
              </div>
            ))}
          </div>
        </div>

        <div className="grid lg:grid-cols-3 gap-8">
          {/* Main Feed */}
          <div className="lg:col-span-2">
            {/* Tabs */}
            <div className="flex gap-2 mb-8">
              {["trending", "latest", "following"].map((tab) => (
                <button key={tab} onClick={() => setActiveTab(tab)} className={`px-5 py-2.5 text-sm font-medium rounded-xl capitalize transition-all duration-300 ${activeTab === tab ? "bg-primary text-primary-foreground shadow-[0_0_20px_var(--glow-primary)]" : "text-muted-foreground hover:text-foreground hover:bg-white/5 border border-border/30"}`}>
                  {tab}
                </button>
              ))}
            </div>

            {/* Posts */}
            <div className="space-y-6">
              {posts.map((post, idx) => (
                <div key={idx} className="bg-card border border-border/30 rounded-2xl p-6 transition-all duration-300 hover:border-primary/30 hover:shadow-[0_0_30px_var(--glow-primary)] group">
                  <div className="flex items-start gap-4">
                    <div className="w-12 h-12 rounded-full bg-gradient-to-br from-primary to-accent flex items-center justify-center text-sm font-bold text-primary-foreground flex-shrink-0 group-hover:shadow-[0_0_20px_var(--glow-primary)] transition-all duration-300">
                      {post.avatar}
                    </div>
                    <div className="flex-1">
                      <div className="flex items-center gap-2 mb-2">
                        <span className="font-semibold">{post.author}</span>
                        <span className="text-muted-foreground text-sm">{post.time}</span>
                      </div>
                      <p className="text-foreground mb-4">{post.content}</p>
                      <div className="flex items-center gap-6 text-sm text-muted-foreground">
                        <button className="flex items-center gap-2 hover:text-primary transition-colors">
                          <span>&#9825;</span> {post.likes}
                        </button>
                        <button className="flex items-center gap-2 hover:text-primary transition-colors">
                          <span>&#128172;</span> {post.comments}
                        </button>
                        <button className="flex items-center gap-2 hover:text-primary transition-colors">
                          <span>&#8599;</span> Share
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>

          {/* Sidebar */}
          <div className="space-y-8">
            {/* Top Chefs */}
            <div className="bg-card border border-border/30 rounded-2xl p-6">
              <h3 className="font-display text-xl font-bold mb-6 flex items-center gap-2">
                <span className="text-primary">&#9733;</span> Top Chefs
              </h3>
              <div className="space-y-4">
                {topChefs.map((chef, idx) => (
                  <div key={idx} className="flex items-center gap-4 p-3 rounded-xl transition-all duration-300 hover:bg-white/5">
                    <div className={`w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold ${chef.rank === 1 ? "bg-yellow-500/20 text-yellow-400" : chef.rank === 2 ? "bg-gray-400/20 text-gray-300" : chef.rank === 3 ? "bg-orange-500/20 text-orange-400" : "bg-primary/10 text-primary"}`}>
                      {chef.rank}
                    </div>
                    <div className="flex-1">
                      <div className="font-medium">{chef.name}</div>
                      <div className="text-sm text-muted-foreground">{chef.points.toLocaleString()} pts</div>
                    </div>
                  </div>
                ))}
              </div>
            </div>

            {/* Active Challenges */}
            <div className="bg-card border border-border/30 rounded-2xl p-6">
              <h3 className="font-display text-xl font-bold mb-6 flex items-center gap-2">
                <span className="text-accent">&#127942;</span> Active Challenges
              </h3>
              <div className="space-y-4">
                {challenges.map((challenge, idx) => (
                  <div key={idx} className="glass rounded-xl p-4 transition-all duration-300 hover:border-primary/30 hover:shadow-[0_0_20px_var(--glow-primary)]">
                    <div className="flex items-center justify-between mb-2">
                      <span className="font-semibold">{challenge.title}</span>
                      <span className="text-xs text-accent font-medium">{challenge.prize}</span>
                    </div>
                    <div className="flex items-center justify-between text-sm text-muted-foreground">
                      <span>{challenge.participants.toLocaleString()} joined</span>
                      <span className="text-primary">{challenge.deadline}</span>
                    </div>
                  </div>
                ))}
              </div>
              <button className="w-full mt-6 px-5 py-3 text-sm font-medium rounded-xl border border-primary/30 text-primary hover:bg-primary/10 transition-all duration-300">
                View All Challenges
              </button>
            </div>
          </div>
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
