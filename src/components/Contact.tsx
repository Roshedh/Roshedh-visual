import { Instagram, Linkedin, Mail, Phone } from "lucide-react";

const Contact = () => {
  return (
    <section id="contact" className="relative py-24 px-4">
      <div className="container mx-auto max-w-4xl">
        <h2 className="mb-4 text-center text-5xl font-bold md:text-6xl">
          Get In Touch
        </h2>
        <p className="mb-16 text-center text-xl text-muted-foreground">
          Let's create something amazing together
        </p>

        {/* SVG Clip Path Definition */}
        <svg width={0} height={0} style={{ position: 'absolute' }}>
          <defs>
            <clipPath id="squircleClip" clipPathUnits="objectBoundingBox">
              <path d="M 0,0.5 C 0,0 0,0 0.5,0 S 1,0 1,0.5 1,1 0.5,1 0,1 0,0.5" />
            </clipPath>
          </defs>
        </svg>

        <div className="flex justify-center">
          <div className="relative">
            <div className="absolute inset-0 bg-black/20 backdrop-blur-xl rounded-2xl border border-white/10 shadow-2xl" />
            <div className="relative flex items-end gap-x-2 p-2">
              {/* Instagram */}
              <a
                href="https://www.instagram.com/_.ro_sh_dh._?igsh=dmVia3FtanA2NWVn"
                target="_blank"
                rel="noopener noreferrer"
                className="relative group"
              >
                <div
                  style={{ clipPath: 'url(#squircleClip)' }}
                  className="w-14 h-14 bg-gradient-to-br from-pink-600 to-orange-600 rounded-xl flex items-center justify-center shadow-lg border border-pink-500/50 cursor-pointer transform transition-all duration-300 ease-out hover:scale-110 hover:-translate-y-2 hover:shadow-2xl"
                >
                  <Instagram className="h-7 w-7 text-white" />
                </div>
              </a>

              {/* LinkedIn */}
              <a
                href="https://www.linkedin.com/in/roshedhsu?utm_source=share_via&utm_content=profile&utm_medium=member_android"
                target="_blank"
                rel="noopener noreferrer"
                className="relative group"
              >
                <div
                  style={{ clipPath: 'url(#squircleClip)' }}
                  className="w-14 h-14 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center shadow-lg border border-blue-500/50 cursor-pointer transform transition-all duration-300 ease-out hover:scale-110 hover:-translate-y-2 hover:shadow-2xl"
                >
                  <Linkedin className="h-7 w-7 text-white" />
                </div>
              </a>

              {/* Email */}
              <a
                href="mailto:roshedh11@gmail.com"
                className="relative group"
              >
                <div
                  style={{ clipPath: 'url(#squircleClip)' }}
                  className="w-14 h-14 bg-gradient-to-br from-gray-700 to-gray-900 rounded-xl flex items-center justify-center shadow-lg border border-gray-600/50 cursor-pointer transform transition-all duration-300 ease-out hover:scale-110 hover:-translate-y-2 hover:shadow-2xl"
                >
                  <Mail className="h-7 w-7 text-white" />
                </div>
              </a>

              {/* Phone */}
              <a
                href="tel:+919946817475"
                className="relative group"
              >
                <div
                  style={{ clipPath: 'url(#squircleClip)' }}
                  className="w-14 h-14 bg-gradient-to-br from-green-600 to-green-800 rounded-xl flex items-center justify-center shadow-lg border border-green-500/50 cursor-pointer transform transition-all duration-300 ease-out hover:scale-110 hover:-translate-y-2 hover:shadow-2xl"
                >
                  <Phone className="h-7 w-7 text-white" />
                </div>
              </a>
            </div>
          </div>
        </div>

        <div className="mt-16 text-center">
          <p className="text-xl italic text-muted-foreground">
            "Creating memories, colorfulness, and happiness through my lens."
          </p>
        </div>
      </div>
    </section>
  );
};

export default Contact;
