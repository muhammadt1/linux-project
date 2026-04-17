# ENSE 353 Lab Reports — Muhammad Tariq

## Stage 1: PC Hardware Assembly & Rocky Linux Installation

Assembled a Dell Precision Tower 3420 workstation by installing 8GB of RAM and a Samsung SSD. Configured the BIOS to disable Secure Boot and enable power-on after power loss, then installed Rocky Linux 9.4 from a bootable USB drive (created with Rufus in UEFI mode). Set up disk partitioning, root password, timezone, and a standard user account during the OS installation wizard.

**Technology Applied:** Dell Precision Tower 3420, Rocky Linux 9.4, Rufus, UEFI Boot, BIOS Configuration, Disk Partitioning

---

## Stage 2: Network Cabling, Network Configuration & Apache Web Server

Crimped a custom Cat5e Ethernet cable using the T568A wiring standard and RJ45 connectors, verified with a cable tester. Configured the server's network interface using `nmtui` with DHCP and auto-connect enabled, then verified connectivity with `ip a`. Installed the Apache HTTP Server (`httpd`), opened port 80 in the firewall using `firewall-cmd`, and created a basic `index.html` page to confirm the web server was accessible from a browser.

**Technology Applied:** T568A Standard, RJ45 Crimping, nmtui, DHCP, `ip a`, Apache httpd, firewall-cmd

---

## Stage 3: SSH Hardening, Cockpit, LAMP Stack & MariaDB

Backed up the SSH config and reconfigured the SSH daemon to listen on a non-standard port (44444), opening the new port through the firewall. Installed Cockpit for browser-based server management. Completed the LAMP stack by adding MariaDB and PHP, confirmed PHP was working via a `phpinfo()` page, then created a `mydb` database in MariaDB containing an `Employees` table to validate the database layer.

**Technology Applied:** SSH (custom port 44444), SELinux, firewall-cmd, Cockpit, LAMP Stack, MariaDB, PHP, phpinfo()

---

## Stage 4: SSL/TLS Certificates, SELinux, phpMyAdmin & NTP

Installed `mod_ssl` and opened port 443 in the firewall. Generated a self-signed SSL certificate using OpenSSL (`openssl req` + `openssl x509`) and configured Apache to serve HTTPS. Adjusted SELinux to permissive mode (`setenforce 0`) and applied proper file context labels for certificate files using `semanage fcontext` and `restorecon`. Installed and configured phpMyAdmin with a blowfish secret for secure cookie encryption. Installed Chrony for NTP time synchronization to keep the server clock accurate.

**Technology Applied:** mod_ssl, OpenSSL (self-signed certs), SELinux (setenforce, semanage, restorecon), phpMyAdmin, Chrony/NTP, HTTPS Port 443

---

## Stage 5: BIND DNS Server & Let's Encrypt HTTPS

Installed BIND (`bind`, `bind-utils`) and started the `named` service. Edited `named.conf` to listen on all interfaces, allow queries from any host, and enable recursion. Created a forward zone file for `tariqm.ursse.org` with A, NS, and MX records, then verified DNS resolution using `dig`. Obtained a trusted SSL certificate from Let's Encrypt using `certbot --apache`. Configured Apache VirtualHost blocks for HTTP-to-HTTPS redirection and used symbolic links to reference the Let's Encrypt certificate files.

**Technology Applied:** BIND DNS (named), named.conf, Zone Files (A/NS/MX records), `dig`, Let's Encrypt, Certbot, Apache VirtualHost, HTTPS Redirects, Symbolic Links

---

## Stage 6: Postfix Mail Server, Dovecot IMAP & Email Pipeline

Updated the DNS zone file with an MX record and an SPF TXT record for email authentication. Installed and configured Postfix as the MTA, setting `myhostname`, `myorigin`, `inet_interfaces`, `mydestination`, and TLS certificate/key paths in `main.cf`. Edited `master.cf` to enable the submission port with TLS encryption and SASL authentication. Installed Dovecot and configured it for IMAP/POP3 access via `10-mail.conf`, `10-auth.conf`, `10-ssl.conf`, and `10-master.conf`. Integrated Postfix with Dovecot over LMTP for local mail delivery, generated 4096-bit Diffie-Hellman parameters for forward secrecy, configured email aliases, and verified the full pipeline with a Telnet SMTP test.

**Technology Applied:** Postfix (SMTP/MTA), Dovecot (IMAP/POP3), LMTP Integration, SASL Authentication, TLS/SSL, Diffie-Hellman (4096-bit), SPF Records, MX Records, Telnet SMTP Testing

---

## Stage 7: Roundcube Webmail

Downloaded Roundcube 1.6.11 via `wget` and enabled the Remi PHP repository to install the required `php-imap` module. Created a dedicated `roundcube` database and user in MariaDB. Set SELinux file context labels (`chcon`) and ACL permissions (`setfacl`) so Apache could access the Roundcube directory. Updated `/etc/hosts` for local DNS resolution and ran the Roundcube web installer at `https://mail.tariqm.ursse.org/installer/` to generate `config.inc.php`. Verified IMAP login and resolved SMTP delivery issues by comparing the configuration against a reference diff.

**Technology Applied:** Roundcube 1.6.11, Remi PHP Repository, php-imap, MariaDB (roundcube DB), SELinux (chcon, setfacl), Apache, Web Installer, IMAP/SMTP Verification

---

## Stage 8: OpenVPN, KDE Plasma Desktop & TigerVNC Remote Access

Set up a full OpenVPN server using Easy-RSA to build a PKI: initialized the CA, generated Diffie-Hellman parameters, and issued server and client certificates. Created a `client.ovpn` configuration file and wrote a custom `openvpn.service` unit alongside `server.conf`. Opened UDP port 1194 in the firewall. Installed the KDE Plasma desktop environment and TigerVNC server, then established a secure remote desktop session by forwarding VNC port 5902 over SSH (`ssh -L 5902:localhost:5902`). Configured KDE power management to lock the screen on idle. Confirmed full VPN connectivity on macOS using TunnelBlick, with the client IP resolving to the University of Regina network (142.3.24.50).

**Technology Applied:** OpenVPN, Easy-RSA, PKI (CA/DH/Certs), PFS Key, client.ovpn, firewall-cmd (UDP 1194), KDE Plasma, TigerVNC, SSH Port Forwarding/Tunneling, TunnelBlick (macOS)
