import { useEffect, useState } from "react";
import cameraImage from "@/assets/sony-alpha-camera.png";

const CameraAnimation = () => {
  const [scrollProgress, setScrollProgress] = useState(0);

  useEffect(() => {
    const handleScroll = () => {
      const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
      const progress = (window.scrollY / totalHeight) * 100;
      setScrollProgress(progress);
    };

    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  // Only show camera between 15% and 85% scroll progress
  const shouldShow = scrollProgress > 15 && scrollProgress < 85;
  const opacity = shouldShow ? Math.min((scrollProgress - 15) / 10, 1) : 0;

  return (
    <div
      className="fixed right-8 bottom-8 z-40 pointer-events-none transition-all duration-700"
      style={{
        opacity,
        transform: `translateY(${-scrollProgress * 2}px) rotate(${scrollProgress * 0.5}deg) scale(${0.8 + scrollProgress * 0.002})`,
      }}
    >
      <img
        src={cameraImage}
        alt="Sony Alpha Camera"
        className="w-32 h-auto md:w-48 drop-shadow-2xl"
        style={{
          filter: `drop-shadow(0 0 20px hsla(20, 90%, 58%, ${opacity * 0.4}))`,
        }}
      />
    </div>
  );
};

export default CameraAnimation;
