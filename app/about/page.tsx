"use client"

import Link from "next/link"

export default function AboutPage() {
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
            { name: "About Us", href: "/about", active: true },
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
        </ul>
      </nav>

      {/* Hero Section */}
      <section className="relative min-h-[60vh] flex items-center justify-center text-center px-6 pt-24 pb-20 overflow-hidden">
        <div className="absolute inset-0 opacity-30 animate-grid-move">
          <div className="absolute inset-0" style={{ backgroundImage: "linear-gradient(oklch(1_0_0_/_0.1) 1px, transparent 1px), linear-gradient(90deg, oklch(1_0_0_/_0.1) 1px, transparent 1px)", backgroundSize: "60px 60px" }} />
        </div>
        <div className="absolute w-[500px] h-[500px] bg-[radial-gradient(circle,oklch(0.85_0.2_195_/_0.25)_0%,transparent_70%)] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 animate-pulse-glow pointer-events-none" />

        <div className="relative z-10 max-w-4xl">
          <h1 className="font-display text-5xl sm:text-6xl md:text-7xl font-bold leading-tight mb-6 bg-gradient-to-r from-foreground via-primary to-accent bg-clip-text text-transparent animate-text-glow">
            About FoodFusion
          </h1>
          <p className="text-lg sm:text-xl text-muted-foreground max-w-2xl mx-auto leading-relaxed">
            We are revolutionizing the way people discover and share culinary experiences through technology and community.
          </p>
        </div>
      </section>

      <div className="relative z-10 max-w-7xl mx-auto px-6 py-20">
        {/* Mission Section */}
        <div className="glass rounded-2xl p-10 mb-16 relative overflow-hidden">
          <div className="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-primary to-transparent" />
          <div className="grid md:grid-cols-2 gap-12 items-center">
            <div>
              <h2 className="font-display text-3xl md:text-4xl font-bold mb-6">Our Mission</h2>
              <p className="text-muted-foreground text-lg leading-relaxed mb-6">
                At FoodFusion, we believe that great food brings people together. Our mission is to create a global platform where culinary enthusiasts can discover, share, and celebrate the art of cooking.
              </p>
              <p className="text-muted-foreground text-lg leading-relaxed">
                We leverage cutting-edge technology to make recipe discovery seamless and inspire creativity in kitchens around the world.
              </p>
            </div>
            <div className="grid grid-cols-2 gap-6">
              {[
                { value: "50K+", label: "Recipes" },
                { value: "1M+", label: "Users" },
                { value: "150+", label: "Countries" },
                { value: "4.9", label: "Rating" },
              ].map((stat, idx) => (
                <div key={idx} className="bg-card border border-border/30 rounded-xl p-6 text-center transition-all duration-300 hover:border-primary hover:shadow-[0_0_30px_var(--glow-primary)]">
                  <div className="font-display text-3xl font-bold text-primary mb-2">{stat.value}</div>
                  <div className="text-muted-foreground text-sm">{stat.label}</div>
                </div>
              ))}
            </div>
          </div>
        </div>

        {/* Values Section */}
        <section className="mb-16">
          <h2 className="font-display text-3xl md:text-4xl font-bold text-center mb-4">Our Core Values</h2>
          <div className="w-20 h-0.5 bg-gradient-to-r from-transparent via-primary to-transparent mx-auto mb-12 shadow-[0_0_20px_var(--primary)]" />

          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            {[
              { icon: "01", title: "Innovation", desc: "Pushing culinary boundaries with AI-powered recommendations and smart recipe matching." },
              { icon: "02", title: "Community", desc: "Building connections through shared passion for food and collaborative cooking experiences." },
              { icon: "03", title: "Quality", desc: "Curating only the finest recipes tested and approved by our expert community." },
            ].map((value, idx) => (
              <div key={idx} className="bg-card border border-border/30 rounded-2xl p-8 transition-all duration-300 hover:-translate-y-2 hover:border-primary hover:shadow-[0_0_30px_var(--glow-primary)] relative overflow-hidden group">
                <div className="absolute -inset-[50%] bg-[conic-gradient(from_0deg,transparent,oklch(0.85_0.2_195_/_0.1),transparent_30%)] opacity-0 group-hover:opacity-100 group-hover:animate-border-rotate" />
                <div className="absolute inset-px bg-card rounded-[calc(1rem-1px)] z-0" />
                <div className="relative z-10">
                  <div className="font-display text-5xl font-bold text-primary/20 mb-4">{value.icon}</div>
                  <h3 className="font-display text-xl font-semibold mb-3">{value.title}</h3>
                  <p className="text-muted-foreground">{value.desc}</p>
                </div>
              </div>
            ))}
          </div>
        </section>

        {/* Team Section */}
        <section className="mb-16">
          <h2 className="font-display text-3xl md:text-4xl font-bold text-center mb-4">Meet Our Team</h2>
          <div className="w-20 h-0.5 bg-gradient-to-r from-transparent via-primary to-transparent mx-auto mb-12 shadow-[0_0_20px_var(--primary)]" />

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            {[
              { name: "Sarah Chen", role: "CEO & Founder", avatar: "SC" },
              { name: "Marcus Rivera", role: "Head Chef", avatar: "MR" },
              { name: "Yuki Tanaka", role: "Tech Lead", avatar: "YT" },
              { name: "Elena Petrov", role: "Community Manager", avatar: "EP" },
            ].map((member, idx) => (
              <div key={idx} className="glass rounded-2xl p-8 text-center transition-all duration-300 hover:-translate-y-2 hover:border-primary/30 hover:shadow-[0_0_30px_var(--glow-primary)] group">
                <div className="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-br from-primary to-accent flex items-center justify-center text-2xl font-bold text-primary-foreground shadow-[0_0_30px_var(--glow-primary)] group-hover:scale-110 transition-transform duration-300">
                  {member.avatar}
                </div>
                <h3 className="font-display text-xl font-semibold mb-2">{member.name}</h3>
                <p className="text-muted-foreground">{member.role}</p>
              </div>
            ))}
          </div>
        </section>

        {/* Timeline Section */}
        <section>
          <h2 className="font-display text-3xl md:text-4xl font-bold text-center mb-4">Our Journey</h2>
          <div className="w-20 h-0.5 bg-gradient-to-r from-transparent via-primary to-transparent mx-auto mb-12 shadow-[0_0_20px_var(--primary)]" />

          <div className="relative">
            <div className="absolute left-1/2 top-0 bottom-0 w-px bg-gradient-to-b from-primary via-accent to-primary hidden md:block" />
            <div className="space-y-12">
              {[
                { year: "2020", title: "The Beginning", desc: "FoodFusion was born from a simple idea: make recipe sharing smarter." },
                { year: "2021", title: "Growth Phase", desc: "Reached 100K users and launched our AI recommendation engine." },
                { year: "2022", title: "Global Expansion", desc: "Expanded to 50+ countries with multi-language support." },
                { year: "2023", title: "Community First", desc: "Launched Community Cookbook and live cooking events." },
                { year: "2024", title: "The Future", desc: "Introducing AR cooking guides and personalized meal planning." },
              ].map((item, idx) => (
                <div key={idx} className={`flex items-center gap-8 ${idx % 2 === 1 ? "md:flex-row-reverse" : ""}`}>
                  <div className={`flex-1 ${idx % 2 === 1 ? "md:text-right" : ""}`}>
                    <div className="glass rounded-xl p-6 transition-all duration-300 hover:border-primary/30 hover:shadow-[0_0_30px_var(--glow-primary)]">
                      <div className="font-display text-2xl font-bold text-primary mb-2">{item.year}</div>
                      <h3 className="font-display text-xl font-semibold mb-2">{item.title}</h3>
                      <p className="text-muted-foreground">{item.desc}</p>
                    </div>
                  </div>
                  <div className="hidden md:flex w-4 h-4 rounded-full bg-primary shadow-[0_0_20px_var(--glow-primary)] flex-shrink-0" />
                  <div className="flex-1 hidden md:block" />
                </div>
              ))}
            </div>
          </div>
        </section>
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
