

//1.THE first priority is to ensure the data that users entrust us with is safe 
//so people should see only what they are permitted to see 

//Biggest issues is leakage if passwords and card numbers 


//Reducing risk
test carefully
reduce on number of unnecessary services to reduce on the number of end points 

 You also need to remove unnecessary services from your web server to decrease the number of 
potential weak points. Each service you are running might have vulnerabilities. Each one needs 
to be kept up to date to ensure that known vulnerabilities are not present. The services that you 
do not use might be more dangerous. If you never use the command rcp, for example, why 
have the service installed?1 If you tell the installer that your machine is a network host, the 

major Linux distributions and Windows will install a large number of services that you do not 
need and should remove.

Authentication means asking peoople to prove their identity

MOst used are passwords and digital signatures a


TO CHECK THE MACHINES THAT DATA PASSES THROUGH FROM YOUR MACHINE a
To see the path that data takes from you to a particular machine, you can use the command 
traceroute (on a Unix machine).

This command gives you the addresses of the machines that 
your data passes through to reach that host. For a host in your own country, data may pass 
through 10 different machines. For an international machine, it may pass through more than 
20 intermediaries. If your organization has a large and complex network, your data might pass 
through 5 machines before it even leaves the building.

MAN IN THE MIDDLE ATTACKS a Attacks that involve accessing or modifying your data as it travels over the network are known 
as man-in-the-middle (MITM) attacks.

THE COSE OF AVOIDING ATTACKS a To protect confidential information, you can encrypt it before it is sent across a network and 
decrypt it at the other end. Web servers often use Secure Sockets Layer (SSL) to accomplish 
this as data travels between web servers and browsers. This is a fairly low-cost, low-effort way 
of securing transmissions, but because your server needs to encrypt and decrypt data rather 
than simply send and receive it, the number of visitors per second that a machine can serve is 
reduced


DATA MODIFICATION

 Although the loss of data could be damaging, modification can be worse. What if somebody 
obtained access to your system and modified files? Although wholesale deletion will  probably 
be noticed and can be remedied from your backup, how long will it take you to notice 
modification?
 Modifications to files could include changes to data or executable files. An attacker’s motiva
tion for altering data might be to deface your site or to obtain fraudulent benefits. Replacing 
executable files with sabotaged versions might give an attacker who has gained access on a 
single occasion a secret backdoor for future visits or a mechanism to gain higher privileges on 
the system.
 You can protect data from modification as it travels over the network by computing a signature. 
This approach does not stop somebody from modifying the data, but if the recipient checks 
that the signature still matches when the file arrives, she will know whether the file has been 
modified. If the data is being encrypted to protect it from unauthorized viewing, using the 
signature will also make it very difficult to modify en route without detection.
 Protecting files stored on your server from modification requires that you use the file 
permission facilities your operating system provides and protect the system from unauthorized 
access. Using file permissions, users can be authorized to use the system but not be given free 
rein to modify system files and other users’ files. 
Detecting modification can be difficult. If, at some point, you realize that your system’s  security 
has been breached, how will you know whether important files have been modified? Some 
files, such as the data files that store your databases, are intended to change over time. Many 
others are intended to stay the same from the time you install them, unless you  deliberately 
upgrade them. Modification of both programs and data can be insidious, but although 
programs can be reinstalled if you suspect modification, you cannot know which version of 
your data was “clean.”
 File integrity assessment software, such as Tripwire, records information about important files 
in a known safe state, probably immediately after installation, and can be used at a later time 
to verify that files are unchanged.

 Reducing the Risk
 You can take various measures to reduce the chance of data loss. Secure your servers against 
crackers. Keep the number of staff with access to your machine to a minimum. Hire only 
competent, careful people. Buy good quality drives. Use Redundant Array of Inexpensive Disks 
(RAID) so that multiple drives can act like one faster, more reliable drive.


 Regardless of its cause, you have only one real protection against data loss: backups. Backing up 
data is not rocket science. On the contrary, it is tedious, dull, and—you hope—useless, but it is 
vital. Make sure that your data is regularly backed up and make sure that you have tested your 
backup procedure to be certain that you can recover. Make sure that your backups are stored 
away from your computers. Although the chances that your premises will burn down or suffer 
some other catastrophic fate are unlikely, storing a backup offsite is a fairly cheap insurance 
policy.

Denial of service Attacks
 One of the most difficult threats to guard against is denial of service. Denial of service (DoS) 
occurs when somebody’s actions make it difficult or impossible for users to access a service, or 
delay their access to a time-critical service.
 Having your servers rendered useless for hours, if not longer, can be a serious burden from 
which to recover. If you consider how ubiquitous many of the major sites on the Internet are 
and how you always expect them to be there, any downtime is a problem.
 Again, as with some of the other threats, a DoS can come from forces other than malicious 
attack. A misconfigured network or an influx of users (after, say, your application being featured 
on a popular tech blog) can have the same effect.
 In early 2013, a series of distributed denial of service (DDoS) attacks were made against US 
financial institutions such as American Express and Wells Fargo. These sites are accustomed 
to high levels of traffic, and have excellent security teams working on them, but they are still 
vulnerable to being shut down for hours by a DoS attack. Although crackers generally havelittle to gain directly from shutting down a website, the proprietor might be losing money, 
time, and reputation.
 Some sites have specific times when they expect to do most of their business. Online 
bookmaking sites experience huge demand just before major sporting events. One way that 
crackers attempted to profit from DDoS attacks in 2004 was by extorting money from online 
bookmakers with the threat of attacking during these peak demand times.
 One of the reasons that DDoS attacks are so difficult to guard against is that they can be carried 
out in a huge number of ways. Methods could include installing a program on a target machine 
that uses most of the system’s processor time, reverse spamming, or using one of many 
automated tools. A reverse spam involves somebody sending out spam with the target listed as 
the sender. This way, the target will have thousands of angry replies to deal with, as well as 
having their real emails classifed as spam.

Automated tools exist to launch distributed DoS attacks on a target. Without needing much 
knowledge, somebody can scan a large number of machines for known vulnerabilities, 
compromise a machine, and install the tool. Because the process is automated, an attacker 
can install the tool on a single host in less than five seconds. When enough machines have 
been co-opted, all are instructed to flood the target with network traffic. Machines that have 
been compromised in such a way are sometimes called zombies or bots, and a collection of 
compromised machines used to launch an attack is called a botnet.


 Reducing the Risk
 Guarding against DoS attacks is difficult in general. With a little research, you can find the 
default ports used by some common DDoS tools and close them. Your router might provide 
mechanisms to limit the percentage of traffic that uses particular protocols such as ICMP. 
Detecting hosts on your network being used to attack others is easier than protecting your 
machines from attack. If every network administrator could be relied on to vigilantly monitor 
his own network, DDoS would not be such a problem.
 It’s generally a good idea to have a plan for what happens when you receive a massive influx of 
traffic, for whatever reason. 
One option is to block known problematic traffic at your load balancer. Of course, this only 
works as long as your load balancer survives, and as long as the traffic is coming from a 
recognizable set of IPs (like some botnets).
 Another option is to develop a mechanism to have a way to make parts or all of the site static, 
even temporarily, and push it to a content distribution network. This works well for managing 
the friendly kind of traffic peak.
 Another is to implement so called feature flagging in your application. This allows you to turn 
features on and off. In times of high load, you might switch off less-critical or more expensive 
features to cope with the extra traffic.
 Some of the cloud hosting vendors, such as Amazon Web Services (AWS), provide auto-scaling 
mechanisms where more servers are automatically added to cope with traffic. This works 
 well for friendly traffic peaks, but may not be helpful in a malicious DDoS situation, because 
auto-scaling can be very expensive.
 Because there are so many possible methods of attack, the only really effective defense is 
to monitor normal traffic behavior and be ready to take countermeasures when abnormal 
situations occur. Under DDoS, even this may not be sufficient.

XSS ATTACKS


Compromised Server
 Although the effects of a compromised server can include the effects of many of the threats 
previously listed, it is still worth noting that sometimes the goal of invaders will be to gain 
access to our system, most often as a super user (administrator on Windows-based systems 
and root on Unix-like systems). With this, they have nearly free reign over the compromised 
computer and can execute any program they want, shut the computer off, or install software.
 We want to be particularly vigilant against this type of attack because one of the first things 
attackers are likely to do after they have compromised a server is to cover their tracks to hide 
the evidence.
 Reducing the Risks
 Protecting against server compromise requires an approach called defense-in-depth, which we 
will discuss in more detail in Chapter 15. In summary, it means thinking about all the possible 
things that could go wrong in different aspects of a system, and putting in layers of protection 
for each aspect.
 One risk mitigation strategy worth mentioning here is the use of an Intrusion Detection System 
(IDS) such as Snort. These are used to monitor and alert for network traffic that looks like 
an attack.


Repudiation
 The final risk we will consider is repudiation. Repudiation occurs when a party involved in a 
transaction denies having taken part. E-commerce examples might include a person ordering 
goods off a website and then denying having authorized the charge on his credit card, or a 
person agreeing to something in email and then claiming that somebody else forged the email.
 Ideally, financial transactions should provide the peace of mind of nonrepudiation to both 
parties. Neither party could deny their part in a transaction, or, more precisely, both parties 
could conclusively prove the actions of the other to a third party, such as a court. In practice, 
this rarely happens.
 Reducing the Risk
 Authentication provides some surety about whom you are dealing with. If issued by a trusted 
organization, digital certificates of authentication can provide greater confidence. The 
certificate authentication system has some flaws, but it’s the current standard.
 Messages sent by each party also need to be tamperproof. There is not much value in being 
able to demonstrate that Corp Pty Ltd sent you a message if you cannot also demonstrate that 
what you received was exactly what the company sent. As mentioned previously, signing or 
encrypting messages makes them difficult to surreptitiously alter.
 For transactions between parties with an ongoing relationship, digital certificates together 
with either encrypted or signed communications are an effective way of limiting repudiation. 


 For one-off transactions, such as the initial contact between a web application and a stranger 
bearing a credit card, they are not so practical.
 Web companies need to provide proof of their identity and a few hundred dollars to a 
certifying authority such as Symantec (http://www.symantec.com/), Thawte (http://www.
 thawte.com/), or Comodo (http://www.comodo.com/) to assure visitors of the company’s bona 
fides. Would that same company be willing to turn away every customer who was not willing 
to do the same to prove his or her identity? For small transactions, merchants are generally 


 Understanding Who We’re Dealing With
 Although we might instinctively classify all those who cause security problems as bad or 
malicious people intent on causing us harm, there are often other actors in this arena who are 
unwitting participants and might not appreciate being called such.


 Attackers and Crackers
 The most obvious and famous group are what we will call crackers or attackers. We resist the 
urge to call them hackers, because this is annoying to real hackers, most of whom are perfectly 
honest and well-intentioned programmers. Crackers attempt, under all sorts of motivations, 
to find weaknesses and work their way past these to achieve their goals. They can be driven 
by greed, if they are after financial information or credit card numbers; be driven by money, if 
they are being paid by a competing firm to get information from your systems; or can simply 
be talented individuals looking for the thrill of breaking into yet another system. Although 
they present a serious threat to us, it is a mistake to focus all our efforts on them.


 Unwitting Users of Infected Machines
 In addition to crackers, we might have to worry about a large number of other people. With all 
the weaknesses and security flaws in many pieces of modern software, an alarming percentage 
of computers are infected with software that performs all sorts of dubious tasks. Some users of 
your internal corporate network might have some of this software on their machines, and that 
software might be attacking your server without those users even realizing it.


 Disgruntled Employees
 Company employees constitute another group you might have to worry about. These employ
ees, for some reason or another, are intent on causing harm to the company for which they 
work. Whatever the motivation, they might attempt to become amateur crackers themselves, 
or acquire tools from external sources by which they can probe and attack servers from inside 
the corporate network. If we secure ourselves well from the outside world, but leave ourselves 
completely exposed internally, we are not secure. This is a good argument for implementing 
what is known as a demilitarized zone (DMZ), which we will cover in the next chapter.


Hardware Thieves
 A security threat you might not think to protect yourself against is somebody simply walking 
into the server room, unplugging a piece of equipment, and walking out of the building with 
it. You might find yourself surprised at how easy it is to walk into a great many corporate 
offices and just stroll around without anybody suspecting anything. Somebody walking into 
the right room at the right time might find themselves with a shiny new server, along with 
hard disks full of sensitive data.


Ourselves
 As unpleasant as it may be to hear, one of the biggest headaches we might have for the security 
of our systems is ourselves and the code we write. If we do not pay attention to security, if we 
write sloppy code and do not spend any attention on testing and verifying the security of our 
system, we have given malicious users a huge helping hand in their attempts to compromise 
our system.
 If you are going to do it, do it properly. The Internet is particularly unforgiving to those prone 
to carelessness or laziness. The hardest part of sticking to this mantra is convincing a boss 
or financial decision maker that this is worthwhile. A few minutes teaching them about the 
negative effects (including those against the bottom line) of security lapses should be enough 
to convince them that the extra effort will be worthwhile in a world where your data is worth 
everything.


