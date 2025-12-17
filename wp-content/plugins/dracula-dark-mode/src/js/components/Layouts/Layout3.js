import {motion} from "framer-motion";

const spring = {
    type: "spring",
    stiffness: 500,
    damping: 30,
    duration: .5,
}

export default function Layout3({data}) {
    const {
        lightLabel,
        darkLabel,
    } = data;

    return (
        <>
            <div className="toggle-prefix">{lightLabel}</div>
            <div className="dracula-toggle-icon-wrap">
                <div className="dracula-toggle-icon" ></div>
            </div>
            <div className="toggle-suffix">{darkLabel}</div>
        </>
    )
}