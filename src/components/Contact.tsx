import { Instagram, Linkedin, Mail, Phone } from "lucide-react";
import { Button } from "@/components/ui/button";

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

        <div className="grid gap-8 md:grid-cols-2">
          <a
            href="https://www.instagram.com/_.ro_sh_dh._?igsh=dmVia3FtanA2NWVn"
            target="_blank"
            rel="noopener noreferrer"
            className="group"
          >
            <div className="flex items-center gap-4 rounded-2xl bg-card p-6 smooth-transition hover:shadow-glow">
              <div className="rounded-full bg-gradient-to-br from-accent to-primary p-3">
                <Instagram className="h-6 w-6" />
              </div>
              <div>
                <p className="font-medium">Instagram</p>
                <p className="text-sm text-muted-foreground">@_.ro_sh_dh._</p>
              </div>
            </div>
          </a>

          <a
            href="https://www.linkedin.com/in/roshedhsu?utm_source=share_via&utm_content=profile&utm_medium=member_android"
            target="_blank"
            rel="noopener noreferrer"
            className="group"
          >
            <div className="flex items-center gap-4 rounded-2xl bg-card p-6 smooth-transition hover:shadow-blue-glow">
              <div className="rounded-full bg-gradient-to-br from-secondary to-primary p-3">
                <Linkedin className="h-6 w-6" />
              </div>
              <div>
                <p className="font-medium">LinkedIn</p>
                <p className="text-sm text-muted-foreground">ROSHEDH S U</p>
              </div>
            </div>
          </a>

          <a
            href="mailto:roshedh11@gmail.com"
            className="group"
          >
            <div className="flex items-center gap-4 rounded-2xl bg-card p-6 smooth-transition hover:shadow-glow">
              <div className="rounded-full bg-gradient-to-br from-primary to-secondary p-3">
                <Mail className="h-6 w-6" />
              </div>
              <div>
                <p className="font-medium">Email</p>
                <p className="text-sm text-muted-foreground">roshedh11@gmail.com</p>
              </div>
            </div>
          </a>

          <a
            href="tel:+919946817475"
            className="group"
          >
            <div className="flex items-center gap-4 rounded-2xl bg-card p-6 smooth-transition hover:shadow-blue-glow">
              <div className="rounded-full bg-gradient-to-br from-secondary to-accent p-3">
                <Phone className="h-6 w-6" />
              </div>
              <div>
                <p className="font-medium">Phone</p>
                <p className="text-sm text-muted-foreground">+91 9946817475</p>
              </div>
            </div>
          </a>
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
