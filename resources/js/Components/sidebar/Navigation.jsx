import Dropdown from "@/Components/sidebar/Dropdown";
import SidebarLink from "@/Components/sidebar/SidebarLink";
import { usePage } from "@inertiajs/react";

export default function NavLinks() {
    const { emp_data } = usePage().props;
    return (
        <nav
            className="flex flex-col flex-grow space-y-1 overflow-y-auto"
            style={{ scrollbarWidth: "none" }}
        >
            <SidebarLink
                href={route("dashboard")}
                label="Dashboard"
                icon={<i className="fa-solid fa-gauge"></i>}
            />

            {/* <SidebarLink
                // href={route("Raw Data")}
                label="Graph"
                icon={<i className="fa-solid fa-chart-bar"></i>}
            /> */}

            <SidebarLink
                href={route("raw_data.index")}
                label="Raw Data"
                icon={<i className="fa-solid fa-database"></i>}
            />
            
            {["superadmin"].includes(emp_data?.emp_role) && (
                <div>
                    <Dropdown
                        label="Maintenance"
                        icon={<i className="fa-solid fa-wrench"></i>}
                        links={[
                            { href: route("machine.status.index"), label: "Machine Status" },
                            { href: route("helper.index"), label: "Machine Helper" },
                        ]}
                    />
                </div>
            )}

            {["superadmin", "admin"].includes(emp_data?.emp_role) && (
                <div>
                    <SidebarLink
                        href={route("admin")}
                        label="Administrators"
                        icon={<i className="fa-solid fa-users"></i>}
                        // notifications={5}
                    />
                </div>
            )}
        </nav>
    );
}
