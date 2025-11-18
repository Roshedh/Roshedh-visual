import Navigation from "@/components/Navigation";
import Hero from "@/components/Hero";
import About from "@/components/About";
import Portfolio from "@/components/Portfolio";
import Contact from "@/components/Contact";
import CameraAnimation from "@/components/CameraAnimation";

const Index = () => {
  return (
    <div className="min-h-screen">
      <CameraAnimation />
      <Navigation />
      <Hero />
      <About />
      <Portfolio />
      <Contact />
      
      <footer className="border-t border-border py-8 text-center text-sm text-muted-foreground">
        <p>© {new Date().getFullYear()} ROSHEDH S U. All rights reserved.</p>
      </footer>
    </div>
  );
};

export default Index;
