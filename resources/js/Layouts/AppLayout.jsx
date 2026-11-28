import { Head, usePage } from "@inertiajs/react";
import Navbar from "@/Components/Navbar";
import Chat from "@/Components/Chat";

export default function AppLayout({ children }) {
	const { meta } = usePage().props;

	return (
		<>
			{meta && (
				<Head title={meta.title}>
					<meta head-key="description" name="description" content={meta.description} />
				</Head>
			)}
			<Navbar />
			{children}
			<Chat />
		</>
	);
}
