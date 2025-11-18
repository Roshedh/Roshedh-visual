import { useEffect, useState } from "react";
import { ChevronDown } from "lucide-react";
import heroImage from "@/assets/fire-performance-1.jpg";

const Hero = () => {
  const [scrollY, setScrollY] = useState(0);

  useEffect(() => {
    const handleScroll = () => setScrollY(window.scrollY);
    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  const scrollToContent = () => {
    window.scrollTo({ top: window.innerHeight, behavior: "smooth" });
  };

  return (
    <section className="relative h-screen w-full overflow-hidden">
      {/* Background Image with Parallax */}
      <div 
        className="absolute inset-0 bg-cover bg-center"
        style={{
          backgroundImage: `url(${heroImage})`,
          transform: `translateY(${scrollY * 0.5}px)`,
        }}
      >
        <div className="absolute inset-0 bg-gradient-to-b from-background/40 via-background/60 to-background" />
      </div>

      {/* Content */}
      <div className="relative z-10 flex h-full flex-col items-center justify-center px-4 text-center">
        <h1 className="mb-4 text-6xl font-bold tracking-tight md:text-8xl animate-fade-in">
          <span className="block gradient-text">ROSHEDH S U</span>
        </h1>
        <p className="mb-8 max-w-2xl text-xl text-muted-foreground md:text-2xl animate-fade-in" style={{ animationDelay: "0.2s" }}>
          Photographer • Videographer • Content Creator
        </p>
        <p className="max-w-3xl text-lg italic text-muted-foreground/80 animate-fade-in" style={{ animationDelay: "0.4s" }}>
          "Creating memories, colorfulness, and happiness through my lens."
        </p>

        {/* Scroll Indicator */}
        <button
          onClick={scrollToContent}
          className="absolute bottom-12 animate-bounce"
          aria-label="Scroll to content"
        >
          <ChevronDown className="h-8 w-8 text-primary" />
        </button>
      </div>
    </section>
  );
};

export default Hero;
