import Image from "@/Components/Image";
import Card from "./spotify/card";
import { motion } from "framer-motion";
const Me1 = "/image/me1.jpeg";
const Me2 = "/image/me2.jpeg";
const Me3 = "/image/me3.jpeg";
import Hr from "@/Components/Hr";

function Title() {
	return (
		<div className="mt-10 flex flex-col justify-start items-center w-full pl-10 md:pl-32">
			<div className="flex justify-center items-center flex-col my-5 self-start ">
				<Hr variant="long"></Hr>
				<h1 className="text-3xl font-bold mt-3">Who Am I?</h1>
			</div>
		</div>
	);
}

export default function About() {
	return (
		<>
			<Title />
			<div className="relative mx-auto container gap-4 px-10 grid grid-cols-1 md:grid-cols-2 mb-10">
				<div className="flex justify-center items-start flex-col mb-5 ">
					<div className="images relative w-full  aspect-square">
						<div className="absolute top-28 left-10 w-[50%]  aspect-square grayscale hover:grayscale-0 transition-all ease duration-300">
							<motion.div
								initial={{ opacity: 0, scale: 0.5, x: 100 }}
								whileInView={{
									opacity: 1,
									scale: 1,
									x: 0,
								}}
								className="relative w-full h-full">
								<Image
									src={Me1}
									alt="Nizam"
									fill
									sizes="(max-width: 768px) 80vw, 40vw"
									className="object-cover"
									placeholder="blur"
								/>
							</motion.div>
						</div>
						<div className="absolute top-16 right-28 w-[30%]  aspect-square grayscale hover:grayscale-0 transition-all ease duration-300">
							<motion.div
								initial={{
									opacity: 0,
									scale: 0.5,
									x: -100,
								}}
								whileInView={{
									opacity: 1,
									scale: 1,
									x: 0,
								}}
								transition={{ delay: 0.3 }}
								className="relative w-full h-full">
								<Image
									src={Me2}
									alt="Nizam"
									fill
									sizes="(max-width: 768px) 60vw, 25vw"
									className="object-cover"
									placeholder="blur"
								/>
							</motion.div>
						</div>
						<div className="absolute bottom-16 right-20 w-[40%]  aspect-square grayscale hover:grayscale-0 transition-all ease duration-300">
							<motion.div
								initial={{
									opacity: 0,
									scale: 0.5,
									x: -100,
								}}
								whileInView={{
									opacity: 1,
									scale: 1,
									x: 0,
								}}
								transition={{
									delay: 0.5,
								}}
								className="relative w-full h-full">
								<Image
									src={Me3}
									alt="Nizam"
									fill
									sizes="(max-width: 768px) 80vw, 35vw"
									className="object-cover"
									placeholder="blur"
								/>
							</motion.div>
						</div>
					</div>
				</div>
				<motion.div
					className="flex justify-center items-start flex-col mb-5 md:px-10"
					initial={{
						opacity: 0,
						x: 200,
					}}
					whileInView={{
						opacity: 1,
						x: 0,
					}}
					transition={{
						delay: 0.5,

						type: "spring",
					}}>
					<h2 className="text-2xl font-bold tracking-wider mb-3">
						Nizzami Ramdhan Arraudy
					</h2>
					<p className="text-gray-600 text-justify title text-lg leading-relaxed">
						I am a{" "}
						<span className="text-black font-medium">
							Product-Minded Software Engineer{" "}
						</span>
						specialized in bridging the gap between{" "}
						<span className="text-black font-medium">
							Modern Web Ecosystems and Enterprise Architectures
						</span>
						. An Informatics Engineering graduate from{" "}
						<span className="text-black font-medium">
							Universitas Islam Negeri Sunan Gunung Djati Bandung
						</span>
						, my professional journey is defined by high-stakes
						projects, ranging from robust government-scale
						microservices to sophisticated{" "}
						<span className="text-black font-medium">
							RAG-powered SaaS products{" "}
						</span>
						designed to bring the power of Generative AI to
						end-users.
						<br />
						<br />
						Recognized as{" "}
						<span className="text-black font-medium">
							Best Computer Science Graduate
						</span>
						, I bring a systems-engineering mindset to everything
						I build, from architecting enterprise-grade backends
						to founding and monetizing an{" "}
						<span className="text-black font-medium">
							AI SaaS product
						</span>
						. Today, I engineer full-stack and AI systems at{" "}
						<span className="text-black font-medium">
							Vouch Technology
						</span>{" "}
						while leading the technical vision as{" "}
						<span className="text-black font-medium">
							Founder & CTO of Arraudy Digital
						</span>
						, spanning multi-agent pipelines and RAG
						architectures. I remain dedicated to delivering
						measurable business value at the intersection of web
						technologies and artificial intelligence.
					</p>
					<Card />
				</motion.div>
			</div>
		</>
	);
}
